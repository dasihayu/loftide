<?php

namespace Database\Seeders;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $replierId = User::query()->value('id');

        $inquiries = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@kargoplus.example.com',
                'company' => 'KargoPlus Logistics',
                'subject' => 'API integration timeline and dedicated squad inquiry',
                'message' => "Hi Loftide team,\n\nWe are planning to integrate our warehouse WMS with three regional courier APIs in Q1. Could you share availability for a 2-engineer backend squad and typical sprint estimation?\n\nBest regards,\nBudi",
                'status' => InquiryStatus::Unread,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(2),
            ],
            [
                'name' => 'Nadia Kusuma',
                'email' => 'nadia@velorahealth.example.com',
                'company' => 'Velora Health',
                'subject' => 'Q1 product sprint retainer scope and rate card',
                'message' => "Hello Loftide,\n\nFollowing our MedLink launch, we want to scope a 3-month continuous improvement retainer focused on clinician mobile scheduling and analytics exports.\n\nAre you open for a discovery call this Thursday?",
                'status' => InquiryStatus::Unread,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(6),
            ],
            [
                'name' => 'Raka Pratama',
                'email' => 'raka@nusantarafintech.example.com',
                'company' => 'PT Nusantara FinTech',
                'subject' => 'Custom ERP and merchant mobile app estimation',
                'message' => "Good afternoon,\n\nWe are looking for a software engineering partner to rebuild our internal procurement ERP and build an accompanying merchant mobile app. Target launch is mid-2027.\n\nPlease let us know what materials you need for a ballpark estimate.",
                'status' => InquiryStatus::Unread,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(18),
            ],
            [
                'name' => 'Dimas Wijaya',
                'email' => 'dimas@soraretail.example.com',
                'company' => 'Sora Retail Systems',
                'subject' => 'Performance audit for multi-outlet POS sync API',
                'message' => "Hi team,\n\nOur retail sync API has been seeing elevated PostgreSQL lock times during weekend peak checkout hours. We saw your zero-downtime pipeline article and would love to schedule a 2-week architecture audit.",
                'status' => InquiryStatus::Replied,
                'replied_by' => $replierId,
                'reply_subject' => 'Re: Performance audit for multi-outlet POS sync API',
                'reply_body' => '<p>Hi Dimas,</p><p>Thanks for reaching out. We can start a focused <strong>2-week PostgreSQL and queue performance audit</strong> next Monday.</p><ul><li>Query plan and lock contention profiling</li><li>Worker pool isolation recommendations</li><li>Actionable remediation roadmap</li></ul><p>Let us know a good slot tomorrow for a 30-minute technical kickoff.</p>',
                'read_at' => now()->subDays(2),
                'replied_at' => now()->subDays(2)->addHours(3),
                'created_at' => now()->subDays(2)->subHours(1),
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'siti@arsipmedia.example.com',
                'company' => 'Arsip Media',
                'subject' => 'Static company profile landing page request',
                'message' => "Hello,\n\nWe need a quick landing page refresh for an upcoming trade expo next week. Let us know if you handle rush 3-day engagements.",
                'status' => InquiryStatus::Archived,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => now()->subDays(9),
                'replied_at' => null,
                'created_at' => now()->subDays(10),
            ],
        ];

        foreach ($inquiries as $inquiry) {
            Inquiry::query()->updateOrCreate(
                [
                    'email' => $inquiry['email'],
                    'subject' => $inquiry['subject'],
                ],
                $inquiry,
            );
        }
    }
}
