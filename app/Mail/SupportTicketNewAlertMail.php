<?php

namespace App\Mail;

use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class SupportTicketNewAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public SupportTicket $ticket,
        public ?SupportMessage $firstMessage = null,
    ) {
        $this->html($this->renderHtml());
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Live Support] Tiket baru {$this->ticket->ticket_code} — {$this->ticket->subject}",
        );
    }

    /**
     * Build the internal CS alert body for a newly opened ticket.
     */
    private function renderHtml(): string
    {
        $ticket = $this->ticket;
        $deskUrl = route('dashboard.support.show', $ticket);
        $rows = [
            'Kode tiket' => $ticket->ticket_code,
            'Pelanggan' => $ticket->customerDisplayName(),
            'Email' => $ticket->customer_email,
            'Telepon / WA' => $ticket->customer_phone,
            'Topik' => $ticket->category,
            'Kebutuhan' => $ticket->packageLabel() ?? 'Belum yakin',
            'Subjek' => $ticket->subject,
        ];

        $table = '';
        foreach ($rows as $label => $value) {
            $table .= '<tr><td style="padding:6px 12px;color:#5b6472;vertical-align:top;width:150px;">'.e($label)
                .'</td><td style="padding:6px 12px;color:#101418;">'.e((string) $value).'</td></tr>';
        }

        $bodySection = '';
        if ($this->firstMessage !== null && filled($this->firstMessage->body)) {
            $bodySection = '<h2 style="font-size:15px;margin:18px 0 6px;">Pesan pembuka</h2>'
                .'<p style="margin:0 0 20px;line-height:1.6;">'.nl2br(e(Str::limit($this->firstMessage->body, 600))).'</p>';
        }

        return '<div style="font-family:Arial,sans-serif;max-width:640px;color:#101418;">'
            .'<h1 style="font-size:19px;margin:0 0 10px;">Tiket Live Support Baru Menunggu Diklaim</h1>'
            .'<p style="margin:0 0 16px;color:#5b6472;">Segera buka Support Desk dan klaim tiket ini agar target SLA respons pertama (&lt; 5 menit) tetap terjaga.</p>'
            .'<table style="border-collapse:collapse;width:100%;background:#f6f7f9;border-radius:8px;">'.$table.'</table>'
            .$bodySection
            .'<p style="margin:18px 0 0;"><a href="'.e($deskUrl).'" style="display:inline-block;background:#1253d1;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Buka &amp; Klaim di Support Desk</a></p>'
            .'</div>';
    }
}
