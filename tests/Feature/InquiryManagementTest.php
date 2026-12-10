<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Mail\InquiryReplyMail;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InquiryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_inbox_routes(): void
    {
        $inquiry = Inquiry::factory()->create();

        $this->get(route('inquiries.index'))->assertRedirect(route('login'));
        $this->get(route('inquiries.show', $inquiry))->assertRedirect(route('login'));
        $this->post(route('inquiries.reply', $inquiry), [])->assertRedirect(route('login'));
        $this->patch(route('inquiries.status', $inquiry), [])->assertRedirect(route('login'));
        $this->delete(route('inquiries.destroy', $inquiry))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_list_search_and_filter_inquiries(): void
    {
        $user = User::factory()->create();
        $unreadLead = Inquiry::factory()->unread()->create([
            'name' => 'Raka Pratama',
            'company' => 'Nusantara FinTech',
            'subject' => 'Custom ERP rebuild estimation',
        ]);
        $repliedLead = Inquiry::factory()->replied()->create([
            'name' => 'Dimas Wijaya',
            'company' => 'Sora Retail',
            'subject' => 'POS sync performance audit',
        ]);

        $this->actingAs($user)
            ->get(route('inquiries.index'))
            ->assertOk()
            ->assertSee($unreadLead->name)
            ->assertSee($repliedLead->name);

        $this->actingAs($user)
            ->get(route('inquiries.index', ['status' => InquiryStatus::Unread->value]))
            ->assertOk()
            ->assertSee($unreadLead->name)
            ->assertDontSee($repliedLead->name);

        $this->actingAs($user)
            ->get(route('inquiries.index', ['search' => 'Nusantara']))
            ->assertOk()
            ->assertSee($unreadLead->name)
            ->assertDontSee($repliedLead->name);
    }

    public function test_viewing_an_unread_inquiry_automatically_marks_it_as_read(): void
    {
        $user = User::factory()->create();
        $inquiry = Inquiry::factory()->unread()->create();

        $this->actingAs($user)
            ->get(route('inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee($inquiry->subject)
            ->assertSee($inquiry->email);

        $inquiry->refresh();

        $this->assertSame(InquiryStatus::Read, $inquiry->status);
        $this->assertNotNull($inquiry->read_at);
    }

    public function test_authenticated_users_can_reply_to_an_inquiry_via_email_with_sanitized_html(): void
    {
        Mail::fake();
        $user = User::factory()->create(['name' => 'Dasi Hayu']);
        $inquiry = Inquiry::factory()->unread()->create([
            'email' => 'client@kargoplus.example.com',
            'subject' => 'API integration timeline',
        ]);

        $response = $this->actingAs($user)->post(route('inquiries.reply', $inquiry), [
            'reply_subject' => 'Re: API integration timeline',
            'reply_body' => '<p>Hello! We can start <strong>next Monday</strong>.</p><script>alert(1)</script>',
        ]);

        $response
            ->assertRedirect(route('inquiries.show', $inquiry))
            ->assertSessionHas('status');

        Mail::assertSent(InquiryReplyMail::class, function (InquiryReplyMail $mail) use ($inquiry): bool {
            $rendered = $mail->render();

            return $mail->hasTo($inquiry->email)
                && $mail->replySubject === 'Re: API integration timeline'
                && str_contains($mail->replyBody, '<strong>next Monday</strong>')
                && ! str_contains($mail->replyBody, '<script>')
                && str_contains($rendered, 'alt="Loftide"');
        });

        $inquiry->refresh();

        $this->assertSame(InquiryStatus::Replied, $inquiry->status);
        $this->assertSame($user->id, $inquiry->replied_by);
        $this->assertSame('Re: API integration timeline', $inquiry->reply_subject);
        $this->assertNotNull($inquiry->replied_at);
        $this->assertStringNotContainsString('<script>', (string) $inquiry->reply_body);
    }

    public function test_reply_validation_rejects_empty_or_script_only_body(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $inquiry = Inquiry::factory()->read()->create();

        $this->actingAs($user)
            ->from(route('inquiries.show', $inquiry))
            ->post(route('inquiries.reply', $inquiry), [
                'reply_subject' => '',
                'reply_body' => '<script>alert("xss")</script>',
            ])
            ->assertRedirect(route('inquiries.show', $inquiry))
            ->assertSessionHasErrors(['reply_subject', 'reply_body']);

        Mail::assertNothingSent();
    }

    public function test_authenticated_users_can_update_inquiry_status_and_delete(): void
    {
        $user = User::factory()->create();
        $inquiry = Inquiry::factory()->read()->create();

        $this->actingAs($user)
            ->from(route('inquiries.show', $inquiry))
            ->patch(route('inquiries.status', $inquiry), [
                'status' => InquiryStatus::Archived->value,
            ])
            ->assertRedirect(route('inquiries.show', $inquiry));

        $this->assertSame(InquiryStatus::Archived, $inquiry->fresh()->status);

        $this->actingAs($user)
            ->from(route('inquiries.show', $inquiry))
            ->patch(route('inquiries.status', $inquiry), [
                'status' => InquiryStatus::Unread->value,
            ])
            ->assertRedirect(route('inquiries.show', $inquiry));

        $this->assertSame(InquiryStatus::Unread, $inquiry->fresh()->status);
        $this->assertNull($inquiry->fresh()->read_at);

        $this->actingAs($user)
            ->delete(route('inquiries.destroy', $inquiry))
            ->assertRedirect(route('inquiries.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }
}
