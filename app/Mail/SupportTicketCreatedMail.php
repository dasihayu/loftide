<?php

namespace App\Mail;

use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SupportTicketCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public SupportTicket $ticket)
    {
        $this->html($this->renderHtml());
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Tiket Live Support {$this->ticket->ticket_code} berhasil dibuka",
        );
    }

    /**
     * Build the customer confirmation email body.
     */
    private function renderHtml(): string
    {
        $ticket = $this->ticket;
        $chatUrl = route('support.show', $ticket);
        $packageLabel = $ticket->packageLabel() ?? 'Belum yakin';

        return '<div style="font-family:Arial,sans-serif;max-width:640px;color:#101418;">'
            .'<h1 style="font-size:20px;margin:0 0 12px;">Halo, '.e($ticket->customerDisplayName()).'.</h1>'
            .'<p style="margin:0 0 16px;line-height:1.6;">Tiket Live Support Anda sudah kami terima dan masuk ke antrean tim Loftide. Spesialis dukungan kami akan segera bergabung.</p>'
            .'<table style="border-collapse:collapse;margin:0 0 18px;width:100%;background:#f6f7f9;border-radius:8px;">'
            .'<tr><td style="padding:8px 12px;color:#5b6472;width:160px;">Kode tiket</td><td style="padding:8px 12px;font-weight:bold;">'.e($ticket->ticket_code).'</td></tr>'
            .'<tr><td style="padding:8px 12px;color:#5b6472;">Subjek</td><td style="padding:8px 12px;">'.e($ticket->subject).'</td></tr>'
            .'<tr><td style="padding:8px 12px;color:#5b6472;">Kebutuhan</td><td style="padding:8px 12px;">'.e($packageLabel).'</td></tr>'
            .'</table>'
            .'<p style="margin:0 0 16px;line-height:1.6;">Simpan email ini agar Anda bisa membuka kembali ruang chat kapan saja—meski berpindah perangkat atau browser:</p>'
            .'<p style="margin:0 0 20px;"><a href="'.e($chatUrl).'" style="display:inline-block;background:#1253d1;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Buka Ruang Live Chat '.e($ticket->ticket_code).'</a></p>'
            .'<p style="margin:0;color:#5b6472;font-size:13px;">Tautan ini bersifat pribadi khusus untuk tiket Anda. Jangan bagikan tautan ke orang lain.</p>'
            .'</div>';
    }
}
