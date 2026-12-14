<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Order $order)
    {
        $this->html($this->renderHtml());
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Pesanan baru {$this->order->reference_code} - {$this->order->packageLabel()}",
        );
    }

    /**
     * Build the internal team notification body without a Blade view.
     */
    private function renderHtml(): string
    {
        $order = $this->order;
        $dashboardUrl = route('orders.show', $order);
        $rows = [
            'Kode referensi' => $order->reference_code,
            'Nama' => $order->name,
            'Email' => $order->email,
            'WhatsApp' => $order->whatsapp ?: '-',
            'Paket' => $order->packageLabel(),
            'Anggaran' => (string) config("packages.budget_ranges.{$order->budget_range}", $order->budget_range),
            'Target selesai' => $order->target_date?->translatedFormat('d F Y') ?? '-',
            'Sumber' => $order->source,
            'Lampiran' => (string) $order->attachments()->count().' file',
        ];

        $table = '';
        foreach ($rows as $label => $value) {
            $table .= '<tr><td style="padding:6px 12px;color:#5b6472;vertical-align:top;">'.e($label)
                .'</td><td style="padding:6px 12px;color:#101418;">'.e((string) $value).'</td></tr>';
        }

        return '<div style="font-family:Arial,sans-serif;max-width:640px;color:#101418;">'
            .'<h1 style="font-size:20px;margin:0 0 12px;">Pesanan baru dari website</h1>'
            .'<p style="margin:0 0 16px;color:#5b6472;">Pesanan ini masuk lewat form /pesanan dan menunggu tindak lanjut.</p>'
            .'<table style="border-collapse:collapse;width:100%;background:#f6f7f9;border-radius:8px;">'.$table.'</table>'
            .'<h2 style="font-size:16px;margin:20px 0 6px;">Yang ingin dicapai</h2>'
            .'<p style="margin:0 0 20px;line-height:1.6;">'.nl2br(e($order->goal)).'</p>'
            .'<p style="margin:0;"><a href="'.e($dashboardUrl).'" style="color:#1253d1;">Buka detail pesanan di dashboard</a></p>'
            .'</div>';
    }
}
