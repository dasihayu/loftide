<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\ServicePackage;
use App\Mail\OrderConfirmationMail;
use App\Mail\OrderReceivedMail;
use App\Models\Order;
use App\Models\OrderAttachment;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_an_order_with_attachment_and_open_its_private_status_page(): void
    {
        Storage::fake('local');
        Mail::fake();

        $response = $this->post(route('public.orders.store'), $this->validPayload([
            'name' => '  Rina Pratama ',
            'email' => '  RINA@Example.com ',
            'whatsapp' => '0812-3456-7890',
            'package' => ServicePackage::AplikasiProfesional->value,
            'attachments' => [
                UploadedFile::fake()->create('brief-proyek.pdf', 240, 'application/pdf'),
            ],
            'utm_source' => 'instagram',
        ]));

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('public.orders.show', $order));

        $this->assertStringStartsWith('ORD-', $order->reference_code);
        $this->assertSame(64, strlen($order->public_token));
        $this->assertSame('Rina Pratama', $order->name);
        $this->assertSame('rina@example.com', $order->email);
        $this->assertSame('6281234567890', $order->whatsapp);
        $this->assertSame(ServicePackage::AplikasiProfesional->value, $order->package);
        $this->assertSame(OrderStatus::Baru, $order->status);
        $this->assertSame('website', $order->source);
        $this->assertSame('instagram', $order->utm_source);
        $this->assertNull($order->email_verified_at);
        $this->assertNotNull($order->consent_at);

        $attachment = $order->attachments()->firstOrFail();
        $this->assertSame('brief-proyek.pdf', $attachment->original_name);
        Storage::disk('local')->assertExists($attachment->path);

        Mail::assertSent(OrderReceivedMail::class);
        Mail::assertSent(OrderConfirmationMail::class);

        $order->update(['internal_note' => 'Catatan internal rahasia']);

        $this->get(route('public.orders.show', $order))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex">', false)
            ->assertDontSee('rel="canonical"', false)
            ->assertSee($order->reference_code)
            ->assertSee(ServicePackage::AplikasiProfesional->label())
            ->assertSee('brief-proyek.pdf')
            ->assertSee('Konfirmasi via WhatsApp')
            ->assertSee(rawurlencode($order->reference_code), false)
            ->assertSee('data-copy-text="'.$order->reference_code.'"', false)
            ->assertDontSee('Catatan internal rahasia');

        $this->get(route('public.orders.show', ['order' => Str::random(64)]))->assertNotFound();
    }

    public function test_order_form_links_selected_package_and_whatsapp_shortcut(): void
    {
        $this->get(route('public.orders.create', ['paket' => ServicePackage::BantuanTugas->value]))
            ->assertOk()
            ->assertSee(ServicePackage::BantuanTugas->label())
            ->assertSee('Tanya cepat via WhatsApp')
            ->assertSee('https://wa.me/', false)
            ->assertSee('Gratis diskusi', false)
            ->assertDontSee('Data dikirim ke dashboard Loftide')
            ->assertDontSee('Harga mulai');
    }

    public function test_public_order_status_page_displays_dynamic_copy_for_every_status(): void
    {
        $order = Order::factory()->create();

        foreach (OrderStatus::cases() as $status) {
            $order->update(['status' => $status]);

            $response = $this->get(route('public.orders.show', $order))
                ->assertOk()
                ->assertSee("Status saat ini: {$status->label()}")
                ->assertSee($status->description())
                ->assertSee($status->publicDotClass());

            if ($status === OrderStatus::Baru) {
                $response->assertDontSee('bg-danger')->assertDontSee('text-danger');
            }

            if ($status === OrderStatus::Batal) {
                $response->assertDontSee('Konfirmasi via WhatsApp');
            } else {
                $response->assertSee('Konfirmasi via WhatsApp');
            }
        }
    }

    public function test_order_form_rejects_invalid_fields_honeypot_and_bad_attachments(): void
    {
        Storage::fake('local');

        $this->from(route('public.orders.create'))
            ->post(route('public.orders.store'), [])
            ->assertRedirect(route('public.orders.create'))
            ->assertSessionHasErrors(['name', 'email', 'package', 'goal', 'budget_range', 'consent']);

        $this->from(route('public.orders.create'))
            ->post(route('public.orders.store'), $this->validPayload([
                'website' => 'https://spam-bot.test',
                'package' => 'paket-tidak-ada',
                'budget_range' => 'sembarang',
                'target_date' => now()->subDay()->toDateString(),
                'attachments' => [
                    UploadedFile::fake()->create('brief.pdf', 100, 'application/pdf'),
                    UploadedFile::fake()->create('gambar.png', 100, 'image/png'),
                    UploadedFile::fake()->create('ketiga.pdf', 100, 'application/pdf'),
                ],
            ]))
            ->assertSessionHasErrors(['website', 'package', 'budget_range', 'target_date', 'attachments']);

        $this->from(route('public.orders.create'))
            ->post(route('public.orders.store'), $this->validPayload([
                'attachments' => [
                    UploadedFile::fake()->create('script.exe', 10, 'application/x-msdownload'),
                ],
            ]))
            ->assertSessionHasErrors(['attachments.0']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_dashboard_order_list_filters_status_note_and_exports_csv_safely(): void
    {
        $admin = User::factory()->create();

        $designOrder = Order::factory()->create([
            'name' => '=HYPERLINK("https://evil.test")',
            'package' => ServicePackage::DesainBrand,
            'status' => OrderStatus::Baru,
        ]);
        $vendorOrder = Order::factory()->create([
            'package' => ServicePackage::Vendor,
            'status' => OrderStatus::Deal,
        ]);

        $this->actingAs($admin)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($designOrder->reference_code)
            ->assertSee($vendorOrder->reference_code);

        $this->actingAs($admin)
            ->get(route('orders.index', ['package' => ServicePackage::DesainBrand->value]))
            ->assertOk()
            ->assertSee($designOrder->reference_code)
            ->assertDontSee($vendorOrder->reference_code);

        $this->actingAs($admin)
            ->get(route('orders.index', ['status' => OrderStatus::Deal->value]))
            ->assertOk()
            ->assertSee($vendorOrder->reference_code)
            ->assertDontSee($designOrder->reference_code);

        $this->actingAs($admin)
            ->get(route('orders.index', ['search' => $designOrder->reference_code]))
            ->assertOk()
            ->assertSee($designOrder->reference_code)
            ->assertDontSee($vendorOrder->reference_code);

        $this->actingAs($admin)
            ->patch(route('orders.status', $designOrder), ['status' => OrderStatus::PenawaranDikirim->value])
            ->assertRedirect();

        $this->assertSame(OrderStatus::PenawaranDikirim, $designOrder->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('orders.note', $designOrder), ['internal_note' => 'Klien minta demo minggu depan.'])
            ->assertRedirect();

        $this->assertSame('Klien minta demo minggu depan.', $designOrder->fresh()->internal_note);

        $csv = $this->actingAs($admin)->get(route('orders.export'));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
        $this->assertStringContainsString('Kode', $csv->streamedContent());
        $this->assertStringContainsString("'=HYPERLINK", $csv->streamedContent());
    }

    public function test_staff_can_download_private_attachment_and_convert_order_to_support_ticket(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create();
        $order = Order::factory()->create([
            'package' => ServicePackage::BantuanTugas,
            'whatsapp' => '628111222333',
        ]);

        Storage::disk('local')->put("orders/{$order->id}/brief.pdf", 'contoh isi brief');
        $attachment = OrderAttachment::factory()->create([
            'order_id' => $order->id,
            'path' => "orders/{$order->id}/brief.pdf",
        ]);

        $this->get(route('orders.index'))->assertRedirect(route('login'));
        $this->get(route('orders.attachment', [$order, $attachment]))->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->get(route('orders.attachment', [$order, $attachment]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)
            ->post(route('orders.ticket', $order))
            ->assertRedirect();

        $ticket = SupportTicket::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame($order->email, $ticket->customer_email);
        $this->assertSame('628111222333', $ticket->customer_phone);
        $this->assertSame(ServicePackage::BantuanTugas->value, $ticket->package);
        $this->assertSame(ServicePackage::BantuanTugas->label(), $ticket->packageLabel());

        $this->actingAs($admin)->post(route('orders.ticket', $order))->assertRedirect();

        $this->assertSame(1, SupportTicket::query()->where('order_id', $order->id)->count());
    }

    /**
     * Build a valid order payload for tests.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'website' => '',
            'name' => 'Rina Pratama',
            'email' => 'rina@example.com',
            'whatsapp' => '081234567890',
            'package' => ServicePackage::DesainBrand->value,
            'goal' => 'Website profil perusahaan siap tayang bulan depan.',
            'budget_range' => '2-5-juta',
            'target_date' => now()->addWeeks(3)->toDateString(),
            'consent' => '1',
        ], $overrides);
    }
}
