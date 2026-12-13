<?php

namespace Tests\Feature;

use App\Enums\MessageSenderType;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Events\SupportMessageSent;
use App\Events\SupportTicketUpdated;
use App\Models\SupportRating;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SupportChatAndKpiTest extends TestCase
{
    use RefreshDatabase;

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
        $this->get(route('dashboard.support.reports'))->assertRedirect(route('login'));
        $this->get(route('dashboard.support.reports.export'))->assertRedirect(route('login'));
        $this->post(route('dashboard.support.claim', $ticket))->assertRedirect(route('login'));
    }
}
