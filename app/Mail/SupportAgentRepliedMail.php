<?php

namespace App\Mail;

use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class SupportAgentRepliedMail extends Mailable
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
            subject: "Balasan baru pada tiket {$this->ticket->ticket_code} — {$this->ticket->subject}",
        );
    }

    /**
     * Build the agent-reply notification email for the customer.
     */
    private function renderHtml(): string
    {
        $ticket = $this->ticket;
        $message = $this->supportMessage;
        $agentName = $message->sender?->name ?? 'Tim Loftide Support';
        $chatUrl = route('support.show', $ticket);
        $excerpt = filled($message->body)
            ? Str::limit($message->body, 500)
            : ($message->hasAttachment() ? "Mengirim lampiran: {$message->attachment_name}" : 'Balasan baru tersedia di ruang chat.');

        return '<div style="font-family:Arial,sans-serif;max-width:640px;color:#101418;">'
            .'<h1 style="font-size:19px;margin:0 0 12px;">Ada balasan baru untuk tiket '.e($ticket->ticket_code).'</h1>'
            .'<p style="margin:0 0 14px;color:#5b6472;line-height:1.6;"><strong>'.e($agentName).'</strong> membalas percakapan Anda terkait <strong>'.e($ticket->subject).'</strong>:</p>'
            .'<div style="margin:0 0 20px;padding:14px 16px;background:#f6f7f9;border-left:4px solid #1253d1;border-radius:6px;line-height:1.6;">'.nl2br(e($excerpt)).'</div>'
            .'<p style="margin:0 0 18px;"><a href="'.e($chatUrl).'" style="display:inline-block;background:#1253d1;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Lanjutkan Live Chat</a></p>'
            .'<p style="margin:0;color:#5b6472;font-size:13px;">Balas langsung melalui tautan ruang chat di atas agar tim kami dapat merespons secara real-time.</p>'
            .'</div>';
    }
}
