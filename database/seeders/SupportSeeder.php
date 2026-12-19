<?php

namespace Database\Seeders;

use App\Enums\MessageSenderType;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\SupportMessage;
use App\Models\SupportRating;
use App\Models\SupportTicket;
use Illuminate\Database\Seeder;

class SupportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csOne = DatabaseSeeder::seedUser(
            'cs_one',
            [
                'name' => 'Alya Pratiwi',
                'email' => 'alya.cs@loftide.com',
                'password' => 'password',
            ],
            [
                'role' => UserRole::Cs,
                'is_available' => true,
            ],
        );

        $csTwo = DatabaseSeeder::seedUser(
            'cs_two',
            [
                'name' => 'Farhan Nugraha',
                'email' => 'farhan.cs@loftide.com',
                'password' => 'password',
            ],
            [
                'role' => UserRole::Cs,
                'is_available' => true,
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
            'subject' => 'Estimasi redesign UI/UX dan aplikasi booking Flutter',
            'category' => 'UI/UX & Design',
            'status' => TicketStatus::Open,
            'last_message_at' => now()->subMinutes(12),
            'created_at' => now()->subMinutes(14),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $openTicket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Halo tim Loftide! Kami ingin merapikan ulang tampilan aplikasi booking pelanggan supaya lebih mudah dipakai di HP. Boleh minta gambaran timeline untuk desain UI/UX sekaligus pengerjaan Flutter-nya?',
            'created_at' => now()->subMinutes(14),
        ]);

        // 2. Tiket aktif yang sedang ditangani CS 1.
        $activeTicket = SupportTicket::query()->create([
            'ticket_code' => 'LFT-LIVE02',
            'customer_name' => 'Reza Mahendra',
            'customer_email' => 'reza@fintrack.example.com',
            'customer_phone' => '081398761234',
            'subject' => 'Verifikasi signature webhook error 401 di staging',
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
            'body' => 'Halo, webhook di server staging kami tiba-tiba mengembalikan 401 saat memverifikasi header HMAC signature. Bisa bantu cek?',
            'created_at' => now()->subMinutes(44),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $activeTicket->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csOne->id,
            'body' => 'Halo Reza, saya langsung cek sekarang. Boleh konfirmasi sebentar, apakah webhook secret di staging sempat diganti setelah deploy kemarin?',
            'created_at' => now()->subMinutes(41),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $activeTicket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => 'Betul! Sekitar dua jam lalu kami sempat rotasi secret-nya di file .env staging.',
            'created_at' => now()->subMinutes(8),
        ]);

        // 3. Tiket selesai dengan rating bintang 5 (CS 1, FRT 2 menit).
        $ratedOne = SupportTicket::query()->create([
            'ticket_code' => 'LFT-DONE03',
            'customer_name' => 'Hendra Gunawan',
            'customer_email' => 'hendra@kargoline.example.com',
            'customer_phone' => '081122334455',
            'subject' => 'Kirim ulang rincian invoice Sprint 4 Q4',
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
            'body' => 'Halo, boleh bantu kirim ulang PDF invoice rincian untuk Sprint 4 dengan nomor PO terbaru?',
            'created_at' => now()->subDays(2),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $ratedOne->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csOne->id,
            'body' => 'Siap, Pak Hendra! PDF invoice lengkap dengan nomor PO terbaru sudah meluncur ke email finance Anda. Kabari ya kalau ada data yang masih perlu disesuaikan.',
            'created_at' => now()->subDays(2)->addMinutes(2),
        ]);
        SupportRating::query()->create([
            'ticket_id' => $ratedOne->id,
            'agent_id' => $csOne->id,
            'score' => 5,
            'tags' => ['Fast Response', 'Clear Solution', 'Friendly'],
            'feedback' => 'Responnya cepat sekali, tidak sampai 5 menit invoice revisi langsung masuk ke email finance kami.',
            'rated_at' => now()->subDays(2)->addMinutes(22),
        ]);

        // 4. Tiket selesai dengan rating bintang 5 (CS 2, FRT 3 menit).
        $ratedTwo = SupportTicket::query()->create([
            'ticket_code' => 'LFT-DONE04',
            'customer_name' => 'Sarah Lim',
            'customer_email' => 'sarah@solstice.example.com',
            'customer_phone' => '081567890123',
            'subject' => 'Estimasi identitas brand dan website company profile',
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
            'body' => 'Halo Loftide, kami sedang menyiapkan peluncuran brand wellness baru dan butuh paket identitas visual sekaligus website yang rapi di mobile.',
            'created_at' => now()->subDays(4),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $ratedTwo->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csTwo->id,
            'body' => 'Halo Sarah, selamat atas rencana peluncuran brand barunya! Saya sudah kirimkan contoh portofolio desain kami dan menyiapkan slot sesi discovery agar kita bisa merapikan timeline serta estimasinya bersama.',
            'created_at' => now()->subDays(4)->addMinutes(3),
        ]);
        SupportRating::query()->create([
            'ticket_id' => $ratedTwo->id,
            'agent_id' => $csTwo->id,
            'score' => 5,
            'tags' => ['Knowledgeable', 'Fast Response'],
            'feedback' => 'Penjelasan tahapan dan estimasi biayanya sangat transparan, jadi kami gampang ambil keputusan.',
            'rated_at' => now()->subDays(4)->addMinutes(31),
        ]);

        // 5. Tiket selesai dengan rating bintang 4 (CS 2, FRT 6 menit).
        $ratedThree = SupportTicket::query()->create([
            'ticket_code' => 'LFT-DONE05',
            'customer_name' => 'Kevin Tan',
            'customer_email' => 'kevin@northstar.example.com',
            'customer_phone' => '081778899001',
            'subject' => 'Notifikasi perpanjangan sertifikat SSL di subdomain',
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
            'body' => 'Halo, kami baru menerima email peringatan masa berlaku SSL di subdomain aplikasi. Bisa bantu pastikan auto-renewal-nya berjalan normal?',
            'created_at' => now()->subDays(6),
        ]);
        SupportMessage::query()->create([
            'ticket_id' => $ratedThree->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $csTwo->id,
            'body' => 'Sudah kami cek dan perbarui, Kevin. HTTPS subdomain Anda kini aktif untuk 90 hari ke depan dan cron auto-renewal sudah terverifikasi berjalan normal.',
            'created_at' => now()->subDays(6)->addMinutes(6),
        ]);
        SupportRating::query()->create([
            'ticket_id' => $ratedThree->id,
            'agent_id' => $csTwo->id,
            'score' => 4,
            'tags' => ['Clear Solution', 'Patient'],
            'feedback' => 'Masalah langsung beres begitu terhubung dan penjelasannya mudah dipahami.',
            'rated_at' => now()->subDays(6)->addMinutes(40),
        ]);
    }
}
