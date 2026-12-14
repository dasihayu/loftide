<?php

namespace App\Mail;

use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class SupportCustomerReplyAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public SupportTicket $ticket,
        public SupportMessage $supportMessage,
    ) {
        $this->html($this->renderHtml());
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Live Support] Pesan baru dari {$this->ticket->customerDisplayName()} ({$this->ticket->ticket_code})",
        );
    }

    /**
     * Build the CS alert email when a customer replies on a ticket.
     */
    private function renderHtml(): string
    {
        $ticket = $this->ticket;
        $message = $this->supportMessage;
        $deskUrl = route('dashboard.support.show', $ticket);
        $excerpt = filled($message->body)
            ? Str::limit($message->body, 500)
            : ($message->hasAttachment() ? "Mengirim lampiran: {$message->attachment_name}" : 'Pesan baru dari pelanggan.');

        return '<div style="font-family:Arial,sans-serif;max-width:640px;color:#101418;">'
            .'<h1 style="font-size:19px;margin:0 0 10px;">Pesan baru di tiket '.e($ticket->ticket_code).'</h1>'
            .'<p style="margin:0 0 14px;color:#5b6472;line-height:1.6;"><strong>'.e($ticket->customerDisplayName()).'</strong> mengirim balasan baru pada tiket <strong>'.e($ticket->subject).'</strong>:</p>'
            .'<div style="margin:0 0 20px;padding:14px 16px;background:#f6f7f9;border-left:4px solid #1253d1;border-radius:6px;line-height:1.6;">'.nl2br(e($excerpt)).'</div>'
            .'<p style="margin:0;"><a href="'.e($deskUrl).'" style="display:inline-block;background:#1253d1;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Buka Chat di Support Desk</a></p>'
            .'</div>';
    }
}
