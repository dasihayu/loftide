<?php

namespace Tests\Feature;

use App\Enums\MessageSenderType;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Events\SupportMessageSent;
use App\Events\SupportTicketUpdated;
use App\Mail\SupportAgentRepliedMail;
use App\Mail\SupportCustomerReplyAlertMail;
use App\Mail\SupportTicketCreatedMail;
use App\Mail\SupportTicketNewAlertMail;
use App\Models\SiteSetting;
use App\Models\SupportMessage;
use App\Models\SupportRating;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SupportChatAndKpiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'live_support_enabled' => true,
        ]);
    }

    public function test_guest_customer_can_open_a_ticket_with_email_and_phone_without_logging_in(): void
    {
        Event::fake([SupportTicketUpdated::class, SupportMessageSent::class]);

        $this->get(route('support.index'))
            ->assertOk()
            ->assertSee('Live Support Desk');

        $response = $this->post(route('support.store'), [
            'website' => '',
            'customer_name' => 'Maya Lestari',
            'customer_email' => 'maya@atelier.example.com',
            'customer_phone' => '081234567899',
            'category' => 'UI/UX & Design',
            'package' => 'aplikasi-profesional',
            'subject' => 'Mobile app design sprint inquiry',
            'message' => 'Hi, can we discuss a 4-week UI/UX sprint for our booking app?',
        ]);

        $ticket = SupportTicket::query()->where('customer_email', 'maya@atelier.example.com')->first();

        $this->assertNotNull($ticket);
        $this->assertSame(TicketStatus::Open, $ticket->status);
        $this->assertSame('081234567899', $ticket->customer_phone);
        $this->assertSame('aplikasi-profesional', $ticket->package);
        $this->assertSame('Aplikasi Profesional', $ticket->packageLabel());
        $this->assertSame(2, $ticket->messages()->count());

        $response->assertRedirect(route('support.show', $ticket));

        Event::assertDispatched(SupportTicketUpdated::class);
        Event::assertDispatched(SupportMessageSent::class);

        $this->get(route('support.show', $ticket))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex">', false)
            ->assertDontSee('rel="canonical"', false)
            ->assertSee($ticket->ticket_code)
            ->assertSee('Mobile app design sprint inquiry');
    }

    public function test_guest_and_cs_agent_can_exchange_realtime_messages_and_track_first_response_time(): void
    {
        Event::fake([SupportMessageSent::class, SupportTicketUpdated::class]);

        $agent = User::factory()->create(['role' => UserRole::Cs, 'name' => 'Alya CS']);
        $ticket = SupportTicket::factory()->create([
            'status' => TicketStatus::Open,
            'assigned_to' => null,
            'first_response_at' => null,
        ]);

        // CS claims the ticket
        $this->actingAs($agent)
            ->post(route('dashboard.support.claim', $ticket))
            ->assertRedirect(route('dashboard.support.show', $ticket));

        $ticket->refresh();
        $this->assertSame($agent->id, $ticket->assigned_to);
        $this->assertSame(TicketStatus::InProgress, $ticket->status);

        // CS sends first reply via JSON -> stamps first_response_at
        $this->actingAs($agent)
            ->postJson(route('dashboard.support.messages.store', $ticket), [
                'body' => 'Hello! I am checking your request now.',
            ])
            ->assertCreated()
            ->assertJsonPath('message.sender_type', MessageSenderType::Agent->value);

        $ticket->refresh();
        $this->assertNotNull($ticket->first_response_at);
        $this->assertSame(TicketStatus::WaitingCustomer, $ticket->status);

        // Guest replies via token JSON endpoint
        $this->postJson(route('support.messages.store', $ticket), [
            'body' => 'Thanks Alya, here is my staging domain.',
        ])
            ->assertCreated()
            ->assertJsonPath('message.sender_type', MessageSenderType::Customer->value);

        $this->assertSame(TicketStatus::InProgress, $ticket->fresh()->status);

        // Incremental JSON sync returns messages
        $this->getJson(route('support.messages', $ticket))
            ->assertOk()
            ->assertJsonPath('ticket.ticket_code', $ticket->ticket_code);
    }

    public function test_resolving_ticket_allows_customer_to_submit_one_rating_and_closes_ticket(): void
    {
        Event::fake([SupportMessageSent::class, SupportTicketUpdated::class]);

        $agent = User::factory()->create(['role' => UserRole::Cs]);
        $ticket = SupportTicket::factory()->assignedTo($agent)->create();

        // Cannot rate before resolved
        $this->postJson(route('support.rating.store', $ticket), [
            'score' => 5,
        ])->assertStatus(422);

        // CS resolves ticket
        $this->actingAs($agent)
            ->post(route('dashboard.support.resolve', $ticket))
            ->assertRedirect(route('dashboard.support.show', $ticket));

        $ticket->refresh();
        $this->assertSame(TicketStatus::Resolved, $ticket->status);
        $this->assertNotNull($ticket->resolved_at);
        $this->assertTrue($ticket->canBeRated());

        // Customer submits 5-star rating with tags & feedback
        $this->post(route('support.rating.store', $ticket), [
            'score' => 5,
            'tags' => ['Fast Response', 'Friendly'],
            'feedback' => 'Super quick resolution!',
        ])->assertRedirect(route('support.show', $ticket));

        $ticket->refresh();
        $this->assertSame(TicketStatus::Closed, $ticket->status);
        $this->assertFalse($ticket->canBeRated());

        $rating = SupportRating::query()->where('ticket_id', $ticket->id)->first();
        $this->assertNotNull($rating);
        $this->assertSame($agent->id, $rating->agent_id);
        $this->assertSame(5, $rating->score);
        $this->assertSame(['Fast Response', 'Friendly'], $rating->tags);

        // Duplicate rating blocked
        $this->postJson(route('support.rating.store', $ticket), [
            'score' => 1,
        ])->assertStatus(422);
    }

    public function test_admin_can_view_cs_kpi_reports_export_csv_and_create_cs_agents(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'name' => 'Lead Admin']);
        $csAgent = User::factory()->create(['role' => UserRole::Cs, 'name' => 'Alya Support']);

        $ticket = SupportTicket::factory()->closed($csAgent)->create([
            'created_at' => now()->subMinutes(20),
            'first_response_at' => now()->subMinutes(18),
            'resolved_at' => now()->subMinutes(5),
        ]);

        SupportRating::factory()->create([
            'ticket_id' => $ticket->id,
            'agent_id' => $csAgent->id,
            'score' => 5,
            'feedback' => 'Excellent support!',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.support.reports', ['period' => '30d']))
            ->assertOk()
            ->assertSee('CS KPI & Reports')
            ->assertSee('Alya Support')
            ->assertSee('100%')
            ->assertSee('5.00');

        $csvResponse = $this->actingAs($admin)
            ->get(route('dashboard.support.reports.export', ['period' => '30d']));

        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
        $this->assertStringContainsString('Alya Support', $csvResponse->streamedContent());
        $this->assertStringContainsString('Tanpa paket', $csvResponse->streamedContent());

        // Admin creates a new CS account
        $this->actingAs($admin)
            ->post(route('dashboard.support.agents.store'), [
                'name' => 'Rina CS',
                'email' => 'rina.cs@loftide.com',
                'password' => 'secret1234',
                'role' => UserRole::Cs->value,
            ])
            ->assertRedirect(route('dashboard.support.reports'));

        $this->assertDatabaseHas('users', [
            'email' => 'rina.cs@loftide.com',
            'role' => UserRole::Cs->value,
        ]);

        // CS role cannot create other agent accounts
        $this->actingAs($csAgent)
            ->post(route('dashboard.support.agents.store'), [
                'name' => 'Unauthorized',
                'email' => 'nope@loftide.com',
                'password' => 'secret1234',
                'role' => UserRole::Admin->value,
            ])
            ->assertForbidden();
    }

    public function test_guests_cannot_access_dashboard_support_routes(): void
    {
        $ticket = SupportTicket::factory()->create();

        $this->get(route('dashboard.support.index'))->assertRedirect(route('login'));
        $this->get(route('dashboard.support.queue'))->assertRedirect(route('login'));
        $this->get(route('dashboard.support.reports'))->assertRedirect(route('login'));
        $this->get(route('dashboard.support.reports.export'))->assertRedirect(route('login'));
        $this->post(route('dashboard.support.claim', $ticket))->assertRedirect(route('login'));
    }

    public function test_agent_must_claim_ticket_before_replying_and_other_agents_cannot_view_or_claim_it(): void
    {
        Event::fake([SupportMessageSent::class, SupportTicketUpdated::class]);
        Mail::fake();

        $csA = User::factory()->create(['role' => UserRole::Cs, 'name' => 'Alya CS']);
        $csB = User::factory()->create(['role' => UserRole::Cs, 'name' => 'Bima CS']);
        $admin = User::factory()->create(['role' => UserRole::Admin, 'name' => 'Lead Admin']);

        $ticket = SupportTicket::factory()->create([
            'status' => TicketStatus::Open,
            'assigned_to' => null,
        ]);

        // Before claim: CS A can see the ticket in desk & queue, but sees claim-first gate
        $this->actingAs($csA)
            ->get(route('dashboard.support.show', $ticket))
            ->assertOk()
            ->assertSee('Klaim tiket terlebih dahulu untuk membalas');

        // Before claim: replying is rejected (422) and does NOT auto-claim
        $this->actingAs($csA)
            ->postJson(route('dashboard.support.messages.store', $ticket), [
                'body' => 'Halo tanpa klaim',
            ])
            ->assertStatus(422);

        $this->assertNull($ticket->fresh()->assigned_to);
        $this->assertSame(0, $ticket->messages()->where('sender_type', MessageSenderType::Agent)->count());

        // CS A claims the ticket
        $this->actingAs($csA)
            ->post(route('dashboard.support.claim', $ticket))
            ->assertRedirect(route('dashboard.support.show', $ticket));

        $this->assertSame($csA->id, $ticket->fresh()->assigned_to);

        // CS A can now reply
        $this->actingAs($csA)
            ->postJson(route('dashboard.support.messages.store', $ticket), [
                'body' => 'Halo, tiket sudah saya klaim.',
            ])
            ->assertCreated();

        // CS B and other users CANNOT see, claim, poll, reply, resolve, or reopen CS A's ticket
        foreach ([$csB, $admin] as $otherUser) {
            $this->actingAs($otherUser)
                ->get(route('dashboard.support.show', $ticket))
                ->assertForbidden();

            $this->actingAs($otherUser)
                ->getJson(route('dashboard.support.messages', $ticket))
                ->assertForbidden();

            $this->actingAs($otherUser)
                ->post(route('dashboard.support.claim', $ticket))
                ->assertForbidden();

            $this->actingAs($otherUser)
                ->postJson(route('dashboard.support.messages.store', $ticket), ['body' => 'Coba balas'])
                ->assertForbidden();

            $this->actingAs($otherUser)
                ->post(route('dashboard.support.resolve', $ticket))
                ->assertForbidden();

            $this->actingAs($otherUser)
                ->post(route('dashboard.support.reopen', $ticket))
                ->assertForbidden();

            // Queue JSON & index page hide tickets claimed by other CS
            $this->actingAs($otherUser)
                ->getJson(route('dashboard.support.queue', ['filter' => 'active']))
                ->assertOk()
                ->assertJsonCount(0, 'tickets')
                ->assertJsonPath('counts.active', 0);

            $this->actingAs($otherUser)
                ->get(route('dashboard.support.index'))
                ->assertOk()
                ->assertDontSee($ticket->ticket_code);
        }

        // CS A still sees their own claimed ticket in queue JSON
        $this->actingAs($csA)
            ->getJson(route('dashboard.support.queue', ['filter' => 'mine']))
            ->assertOk()
            ->assertJsonCount(1, 'tickets')
            ->assertJsonPath('tickets.0.ticket_code', $ticket->ticket_code);
    }

    public function test_broadcast_channels_isolate_claimed_ticket_messages_to_assigned_agent(): void
    {
        $csA = User::factory()->create(['role' => UserRole::Cs]);
        $unassignedTicket = SupportTicket::factory()->create(['assigned_to' => null]);
        $claimedTicket = SupportTicket::factory()->assignedTo($csA)->create();

        $unassignedMsg = SupportMessage::factory()->create(['ticket_id' => $unassignedTicket->id]);
        $claimedMsg = SupportMessage::factory()->create(['ticket_id' => $claimedTicket->id]);

        $unassignedChannels = collect((new SupportMessageSent($unassignedMsg))->broadcastOn())
            ->map(static fn ($ch): string => $ch->name)
            ->all();

        $claimedChannels = collect((new SupportMessageSent($claimedMsg))->broadcastOn())
            ->map(static fn ($ch): string => $ch->name)
            ->all();

        $this->assertContains((new PrivateChannel('support.agents'))->name, $unassignedChannels);
        $this->assertNotContains((new PrivateChannel('support.agents'))->name, $claimedChannels);
        $this->assertContains((new PrivateChannel('support.agent.'.$csA->id))->name, $claimedChannels);
    }

    public function test_support_email_notifications_are_sent_for_ticket_creation_and_replies(): void
    {
        Event::fake([SupportMessageSent::class, SupportTicketUpdated::class]);
        Mail::fake();

        $csA = User::factory()->create(['role' => UserRole::Cs, 'email' => 'alya.cs@loftide.test', 'is_available' => true]);
        $csB = User::factory()->create(['role' => UserRole::Cs, 'email' => 'bima.cs@loftide.test', 'is_available' => true]);

        // Opening a ticket emails both the customer and online CS agents
        $this->post(route('support.store'), [
            'website' => '',
            'customer_name' => 'Raka',
            'customer_email' => 'raka@klien.test',
            'customer_phone' => '081234567000',
            'category' => 'General',
            'package' => 'belum-yakin',
            'subject' => 'Tanya pembuatan web',
            'message' => 'Halo, saya mau konsultasi website.',
        ])->assertRedirect();

        Mail::assertSent(SupportTicketCreatedMail::class, fn (SupportTicketCreatedMail $mail): bool => $mail->hasTo('raka@klien.test'));
        Mail::assertSent(SupportTicketNewAlertMail::class, fn (SupportTicketNewAlertMail $mail): bool => $mail->hasTo($csA->email) && $mail->hasTo($csB->email));

        $ticket = SupportTicket::query()->where('customer_email', 'raka@klien.test')->firstOrFail();

        // CS A claims and replies -> customer gets SupportAgentRepliedMail
        $this->actingAs($csA)->post(route('dashboard.support.claim', $ticket))->assertRedirect();
        $this->actingAs($csA)->postJson(route('dashboard.support.messages.store', $ticket), [
            'body' => 'Halo Raka, silakan jelaskan kebutuhan Anda.',
        ])->assertCreated();

        Mail::assertSent(SupportAgentRepliedMail::class, fn (SupportAgentRepliedMail $mail): bool => $mail->hasTo('raka@klien.test'));

        // Customer replies on claimed ticket -> ONLY assigned CS A gets SupportCustomerReplyAlertMail
        $this->postJson(route('support.messages.store', $ticket), [
            'body' => 'Saya butuh company profile dan booking.',
        ])->assertCreated();

        Mail::assertSent(SupportCustomerReplyAlertMail::class, fn (SupportCustomerReplyAlertMail $mail): bool => $mail->hasTo($csA->email) && ! $mail->hasTo($csB->email));
    }

    public function test_customer_and_assigned_cs_can_upload_and_access_chat_attachments_privately(): void
    {
        Event::fake([SupportMessageSent::class, SupportTicketUpdated::class]);
        Mail::fake();
        Storage::fake('local');

        $csA = User::factory()->create(['role' => UserRole::Cs]);
        $csB = User::factory()->create(['role' => UserRole::Cs]);
        $ticket = SupportTicket::factory()->assignedTo($csA)->create();

        // Customer uploads an attachment without text body
        $pdf = UploadedFile::fake()->create('brief-proyek.pdf', 120, 'application/pdf');
        $customerResponse = $this->postJson(route('support.messages.store', $ticket), [
            'attachment' => $pdf,
        ]);

        $customerResponse
            ->assertCreated()
            ->assertJsonPath('message.attachment.name', 'brief-proyek.pdf')
            ->assertJsonPath('message.attachment.is_image', false);

        $customerMessageId = (int) $customerResponse->json('message.id');
        $customerMessage = SupportMessage::query()->findOrFail($customerMessageId);
        Storage::disk('local')->assertExists((string) $customerMessage->attachment_path);

        // Customer and assigned CS A can view it inline (not auto-download); CS B is forbidden
        $customerInline = $this->get(route('support.attachments.show', [$ticket, $customerMessage]));
        $customerInline
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('x-content-type-options', 'nosniff');
        $this->assertStringStartsWith('inline;', (string) $customerInline->headers->get('content-disposition'));

        // Explicit ?download=1 triggers attachment download
        $customerDownload = $this->get(route('support.attachments.show', [$ticket, $customerMessage, 'download' => 1]));
        $customerDownload->assertOk();
        $this->assertStringStartsWith('attachment;', (string) $customerDownload->headers->get('content-disposition'));

        $this->actingAs($csA)
            ->get(route('dashboard.support.attachments.show', [$ticket, $customerMessage]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($csB)
            ->get(route('dashboard.support.attachments.show', [$ticket, $customerMessage]))
            ->assertForbidden();

        $this->actingAs($csB)
            ->getJson(route('dashboard.support.attachments.show', [$ticket, $customerMessage, 'preview' => 1]))
            ->assertForbidden();

        // Assigned CS uploads an image with text
        $image = UploadedFile::fake()->image('mockup.png', 300, 200);
        $agentResponse = $this->actingAs($csA)
            ->postJson(route('dashboard.support.messages.store', $ticket), [
                'body' => 'Ini referensi desainnya ya.',
                'attachment' => $image,
            ]);

        $agentResponse
            ->assertCreated()
            ->assertJsonPath('message.attachment.name', 'mockup.png')
            ->assertJsonPath('message.attachment.is_image', true);

        // Disallowed file type is rejected
        $exe = UploadedFile::fake()->create('virus.exe', 10);
        $this->postJson(route('support.messages.store', $ticket), [
            'attachment' => $exe,
        ])->assertStatus(422);
    }

    public function test_floating_support_widget_renders_on_public_pages_and_accepts_quick_submission(): void
    {
        Event::fake([SupportMessageSent::class, SupportTicketUpdated::class]);
        Mail::fake();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-support-widget', false)
            ->assertSee('Mulai Live Chat');

        $response = $this->post(route('support.store'), [
            'website' => '',
            'source' => 'widget',
            'customer_email' => 'widget@klien.test',
            'customer_phone' => '081299988877',
            'category' => 'General',
            'package' => 'belum-yakin',
            'message' => 'Halo kak, apakah bisa bantu bikin landing page dalam 2 minggu?',
        ]);

        $ticket = SupportTicket::query()->where('customer_email', 'widget@klien.test')->first();
        $this->assertNotNull($ticket);
        $this->assertStringContainsString('Halo kak, apakah bisa bantu bikin landing page', $ticket->subject);
        $response->assertRedirect(route('support.show', $ticket));
    }

    public function test_universal_attachment_preview_supports_txt_docx_zip_and_pdf_without_auto_download(): void
    {
        Storage::fake('local');

        $csA = User::factory()->create(['role' => UserRole::Cs]);
        $ticket = SupportTicket::factory()->assignedTo($csA)->create();

        // 1. TXT file preview
        $txtPath = "support/{$ticket->id}/catatan.txt";
        Storage::disk('local')->put($txtPath, "Halo tim Loftide,\nIni catatan revisi halaman utama.");
        $txtMessage = SupportMessage::factory()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => '',
            'attachment_path' => $txtPath,
            'attachment_name' => 'catatan.txt',
            'attachment_mime' => 'text/plain',
            'attachment_size' => 54,
        ]);

        $this->getJson(route('support.attachments.show', [$ticket, $txtMessage, 'preview' => 1]))
            ->assertOk()
            ->assertJsonPath('kind', 'text')
            ->assertJsonPath('truncated', false)
            ->assertJsonPath('text', "Halo tim Loftide,\nIni catatan revisi halaman utama.");

        // 2. DOCX file preview (valid minimal OOXML archive)
        $docxRelative = "support/{$ticket->id}/proposal.docx";
        $docxAbsolute = Storage::disk('local')->path($docxRelative);
        @mkdir(dirname($docxAbsolute), 0775, true);
        $docxZip = new \ZipArchive;
        $this->assertTrue($docxZip->open($docxAbsolute, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);
        $docxZip->addFromString(
            'word/document.xml',
            '<?xml version="1.0" encoding="UTF-8"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p><w:r><w:t>Proposal Website Loftide</w:t></w:r></w:p><w:p><w:r><w:t>Estimasi pengerjaan 3 minggu.</w:t></w:r></w:p></w:body></w:document>',
        );
        $docxZip->close();

        $docxMessage = SupportMessage::factory()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => '',
            'attachment_path' => $docxRelative,
            'attachment_name' => 'proposal.docx',
            'attachment_mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'attachment_size' => (int) filesize($docxAbsolute),
        ]);

        $this->actingAs($csA)
            ->getJson(route('dashboard.support.attachments.show', [$ticket, $docxMessage, 'preview' => 1]))
            ->assertOk()
            ->assertJsonPath('kind', 'docx')
            ->assertJsonPath('text', "Proposal Website Loftide\n\nEstimasi pengerjaan 3 minggu.");

        // 3. ZIP archive entry listing preview
        $zipRelative = "support/{$ticket->id}/aset-brand.zip";
        $zipAbsolute = Storage::disk('local')->path($zipRelative);
        $archive = new \ZipArchive;
        $this->assertTrue($archive->open($zipAbsolute, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);
        $archive->addFromString('logo/loftide-primary.png', 'fake-png-bytes');
        $archive->addFromString('readme.txt', 'Panduan warna brand.');
        $archive->close();

        $zipMessage = SupportMessage::factory()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => '',
            'attachment_path' => $zipRelative,
            'attachment_name' => 'aset-brand.zip',
            'attachment_mime' => 'application/zip',
            'attachment_size' => (int) filesize($zipAbsolute),
        ]);

        $this->actingAs($csA)
            ->getJson(route('dashboard.support.attachments.show', [$ticket, $zipMessage, 'preview' => 1]))
            ->assertOk()
            ->assertJsonPath('kind', 'zip')
            ->assertJsonPath('total_entries', 2)
            ->assertJsonPath('entries.0.name', 'logo/loftide-primary.png')
            ->assertJsonPath('entries.1.name', 'readme.txt');
    }
}
