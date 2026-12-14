<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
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
            subject: "Kami sudah menerima pesanan {$this->order->reference_code}",
        );
    }

    /**
     * Build the customer confirmation body without a Blade view.
     */
    private function renderHtml(): string
    {
        $order = $this->order;
        $statusUrl = route('public.orders.show', $order);
        $budget = (string) config("packages.budget_ranges.{$order->budget_range}", $order->budget_range);
        $whatsappUrl = SiteSetting::current()->whatsappUrl(
            "Halo tim Loftide, saya {$order->name} baru mengirim pesanan {$order->reference_code} untuk paket {$order->packageLabel()}. Mohon dibantu proses ya."
        );

        $whatsappBlock = $whatsappUrl !== null
            ? '<p style="margin:0 0 20px;line-height:1.6;">Ingin konfirmasi lebih cepat? <a href="'.e($whatsappUrl).'" style="color:#103040;font-weight:bold;">Konfirmasi via WhatsApp dengan kode '.e($order->reference_code).'</a>.</p>'
            : '';

        return '<div style="font-family:Arial,sans-serif;max-width:640px;color:#101418;">'
            .'<h1 style="font-size:20px;margin:0 0 12px;">Terima kasih, '.e($order->name).'.</h1>'
            .'<p style="margin:0 0 16px;line-height:1.6;">Pesanan Anda sudah kami terima. Tim Loftide akan meninjau kebutuhan Anda dan menghubungi lewat email atau WhatsApp dalam 1x24 jam kerja.</p>'
            .'<table style="border-collapse:collapse;margin:0 0 16px;">'
            .'<tr><td style="padding:4px 12px 4px 0;color:#5b6472;">Kode referensi</td><td style="padding:4px 0;font-weight:bold;">'.e($order->reference_code).'</td></tr>'
            .'<tr><td style="padding:4px 12px 4px 0;color:#5b6472;">Paket</td><td style="padding:4px 0;">'.e($order->packageLabel()).'</td></tr>'
            .'<tr><td style="padding:4px 12px 4px 0;color:#5b6472;">Perkiraan anggaran</td><td style="padding:4px 0;">'.e($budget).'</td></tr>'
            .'</table>'
            .$whatsappBlock
            .'<p style="margin:0 0 20px;line-height:1.6;">Simpan email ini. Anda bisa membuka halaman status pesanan kapan saja lewat tautan berikut:</p>'
            .'<p style="margin:0 0 20px;"><a href="'.e($statusUrl).'" style="color:#1253d1;">Lihat status pesanan '.e($order->reference_code).'</a></p>'
            .'<p style="margin:0;color:#5b6472;font-size:13px;">Halaman ini hanya bisa dibuka lewat tautan pribadi Anda. Jangan bagikan tautannya ke orang lain.</p>'
            .'</div>';
    }
}
