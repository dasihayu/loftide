<?php

namespace Database\Seeders;

use App\Enums\MessageSenderType;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\SupportMessage;
use App\Models\SupportRating;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csOne = User::query()->firstOrCreate(
            ['email' => 'alya.cs@loftide.com'],
            [
                'name' => 'Alya Pratiwi',
                'password' => 'password',
                'role' => UserRole::Cs,
                'is_available' => true,
                'email_verified_at' => now(),
            ],
        );

        $csTwo = User::query()->firstOrCreate(
            ['email' => 'farhan.cs@loftide.com'],
            [
                'name' => 'Farhan Nugraha',
                'password' => 'password',
                'role' => UserRole::Cs,
                'is_available' => true,
                'email_verified_at' => now(),
            ],
        );

        if (SupportTicket::query()->exists()) {
            return;
        }

        // 1. Tiket terbuka tanpa petugas yang siap ditangani tim layanan.
        $openTicket = SupportTicket::query()->create([
            'ticket_code' => 'LFT-OPEN01',
            'customer_name' => 'Clara Wijaya',
            'customer_email' => 'clara@meridian.example.com',
            'customer_phone' => '081234500112',
            'subject' => 'Desain ulang UI/UX dan jadwal aplikasi mobile',
            'category' => 'UI/UX & Desain',
            'status' => TicketStatus::Open,
            'last_message_at' => now()->subMinutes(12),
            'created_at' => now()->subMinutes(14),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $openTicket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Hi Loftide team! We want to redesign our customer booking app and need a ballpark timeline for UI/UX + Flutter delivery.',
            'created_at' => now()->subMinutes(14),
        ]);

        // 2. Active In-Progress Ticket assigned to CS 1
        $activeTicket = SupportTicket::query()->create([
            'ticket_code' => 'LFT-LIVE02',
            'customer_name' => 'Reza Mahendra',
            'customer_email' => 'reza@fintrack.example.com',
            'customer_phone' => '081398761234',
            'subject' => 'Webhook signature verification error on staging',
            'category' => 'Technical Support',
            'status' => TicketStatus::InProgress,
            'assigned_to' => $csOne->id,
            'first_response_at' => now()->subMinutes(41),
            'last_message_at' => now()->subMinutes(8),
            'created_at' => now()->subMinutes(44),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $activeTicket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Hello, our staging webhook returns 401 when verifying the HMAC signature header.',
            'created_at' => now()->subMinutes(44),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $activeTicket->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csOne->id,
            'body' => 'Hi Reza! Checking this right now — could you confirm if your webhook secret was rotated after yesterday\'s deploy?',
            'created_at' => now()->subMinutes(41),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $activeTicket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Yes! We rotated it in staging .env about two hours ago.',
            'created_at' => now()->subMinutes(8),
        ]);

        // 3. Resolved & Rated Ticket (CS 1 - 5 stars, fast FRT 2m)
        $ratedOne = SupportTicket::query()->create([
            'ticket_code' => 'LFT-DONE03',
            'customer_name' => 'Hendra Gunawan',
            'customer_email' => 'hendra@kargoline.example.com',
            'customer_phone' => '081122334455',
            'subject' => 'Invoice & billing breakdown for Q4 sprint',
            'category' => 'Billing',
            'status' => TicketStatus::Closed,
            'assigned_to' => $csOne->id,
            'first_response_at' => now()->subDays(2)->addMinutes(2),
            'resolved_at' => now()->subDays(2)->addMinutes(18),
            'last_message_at' => now()->subDays(2)->addMinutes(18),
            'created_at' => now()->subDays(2),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $ratedOne->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Could you resend the itemized PDF invoice for Sprint 4?',
            'created_at' => now()->subDays(2),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $ratedOne->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csOne->id,
            'body' => 'Sent straight to your finance email with the updated PO number attached!',
            'created_at' => now()->subDays(2)->addMinutes(2),
        ]);
        SupportRating::query()->create([
            'ticket_id' => $ratedOne->id,
            'agent_id' => $csOne->id,
            'score' => 5,
            'tags' => ['Fast Response', 'Clear Solution', 'Friendly'],
            'feedback' => 'Super quick and helpful turnaround.',
            'rated_at' => now()->subDays(2)->addMinutes(22),
        ]);

        // 4. Resolved & Rated Ticket (CS 2 - 5 stars, FRT 3m)
        $ratedTwo = SupportTicket::query()->create([
            'ticket_code' => 'LFT-DONE04',
            'customer_name' => 'Sarah Lim',
            'customer_email' => 'sarah@solstice.example.com',
            'customer_phone' => '081567890123',
            'subject' => 'Brand identity + company profile website estimate',
            'category' => 'Project Inquiry',
            'status' => TicketStatus::Closed,
            'assigned_to' => $csTwo->id,
            'first_response_at' => now()->subDays(4)->addMinutes(3),
            'resolved_at' => now()->subDays(4)->addMinutes(26),
            'last_message_at' => now()->subDays(4)->addMinutes(26),
            'created_at' => now()->subDays(4),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $ratedTwo->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Looking for visual design + responsive website for our new wellness brand.',
            'created_at' => now()->subDays(4),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $ratedTwo->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csTwo->id,
            'body' => 'Hi Sarah! We would love to help. I have booked a discovery call slot and shared our creative portfolio deck.',
            'created_at' => now()->subDays(4)->addMinutes(3),
        ]);
        SupportRating::query()->create([
            'ticket_id' => $ratedTwo->id,
            'agent_id' => $csTwo->id,
            'score' => 5,
            'tags' => ['Knowledgeable', 'Fast Response'],
            'feedback' => 'Very clear timeline and transparent pricing.',
            'rated_at' => now()->subDays(4)->addMinutes(31),
        ]);

        // 5. Resolved & Rated Ticket (CS 2 - 4 stars, FRT 6m)
        $ratedThree = SupportTicket::query()->create([
            'ticket_code' => 'LFT-DONE05',
            'customer_name' => 'Kevin Tan',
            'customer_email' => 'kevin@northstar.example.com',
            'customer_phone' => '081778899001',
            'subject' => 'SSL certificate renewal notice on custom domain',
            'category' => 'Technical Support',
            'status' => TicketStatus::Closed,
            'assigned_to' => $csTwo->id,
            'first_response_at' => now()->subDays(6)->addMinutes(6),
            'resolved_at' => now()->subDays(6)->addMinutes(35),
            'last_message_at' => now()->subDays(6)->addMinutes(35),
            'created_at' => now()->subDays(6),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $ratedThree->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Received an SSL expiry alert on our subdomain, can your team verify auto-renewal?',
            'created_at' => now()->subDays(6),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $ratedThree->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csTwo->id,
            'body' => 'Checked and renewed the certificate — HTTPS is valid for the next 90 days with auto-renewal verified.',
            'created_at' => now()->subDays(6)->addMinutes(6),
        ]);
        SupportRating::query()->create([
            'ticket_id' => $ratedThree->id,
            'agent_id' => $csTwo->id,
            'score' => 4,
            'tags' => ['Clear Solution', 'Patient'],
            'feedback' => 'Resolved smoothly once connected.',
            'rated_at' => now()->subDays(6)->addMinutes(40),
        ]);
    }
}
