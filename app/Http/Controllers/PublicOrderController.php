<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\ServicePackage;
use App\Http\Requests\Orders\StoreOrderRequest;
use App\Mail\OrderConfirmationMail;
use App\Mail\OrderReceivedMail;
use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PublicOrderController extends Controller
{
    /**
     * Display the public order form with an optional preselected package.
     */
    public function create(Request $request): View
    {
        $requested = ServicePackage::tryFrom((string) $request->query('paket', ''));
        $settings = SiteSetting::current();
        $prices = $settings->packagePrices();
        $packageDetails = [];

        foreach (ServicePackage::cases() as $package) {
            $waPrompt = $package === ServicePackage::BelumYakin
                ? 'Halo tim Loftide, saya ingin tanya cepat dulu sebelum mengisi form pesanan.'
                : "Halo tim Loftide, saya ingin tanya cepat tentang paket {$package->label()} sebelum mengisi form pesanan.";

            $packageDetails[$package->value] = [
                'value' => $package->value,
                'label' => $package->label(),
                'description' => $package->description(),
                'timeline' => $package->timeline(),
                'price' => trim((string) ($prices[$package->value] ?? '')),
                'detail_url' => $package === ServicePackage::BelumYakin
                    ? route('public.services.index')
                    : route('public.services.show', ['package' => $package->value]),
                'whatsapp_url' => $settings->whatsappUrl($waPrompt),
            ];
        }

        return view('public.orders.create', [
            'selectedPackage' => $requested?->value ?? ServicePackage::BelumYakin->value,
            'packageOptions' => ServicePackage::options(),
            'packageDetails' => $packageDetails,
            'budgetRanges' => (array) config('packages.budget_ranges', []),
        ]);
    }

    /**
     * Store a new order submitted from the public website.
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $order = null;

        DB::beginTransaction();

        try {
            $order = Order::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'whatsapp' => $validated['whatsapp'] ?? null,
                'package' => $validated['package'],
                'goal' => $validated['goal'],
                'budget_range' => $validated['budget_range'],
                'target_date' => $validated['target_date'] ?? null,
                'consent_at' => now(),
                'status' => OrderStatus::Baru,
                'source' => 'website',
                'utm_source' => $validated['utm_source'] ?? $request->query('utm_source'),
                'utm_medium' => $validated['utm_medium'] ?? $request->query('utm_medium'),
                'utm_campaign' => $validated['utm_campaign'] ?? $request->query('utm_campaign'),
            ]);

            foreach ((array) $request->file('attachments', []) as $file) {
                $path = $file->store("orders/{$order->id}", 'local');

                if ($path === false) {
                    throw new RuntimeException('Lampiran pesanan gagal disimpan.');
                }

                $order->attachments()->create([
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => (string) $file->getClientMimeType(),
                    'size' => (int) $file->getSize(),
                ]);
            }

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();

            if ($order !== null) {
                Storage::disk('local')->deleteDirectory("orders/{$order->id}");
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors(['attachments' => 'Pesanan belum bisa disimpan. Coba kirim ulang, atau hubungi kami lewat halaman support.']);
        }

        $this->notifyTeam($order);
        $this->notifyCustomer($order);

        return redirect()
            ->route('public.orders.show', $order)
            ->with('status', 'Pesanan diterima. Simpan halaman ini untuk memantau status.');
    }

    /**
     * Display the private status page for the customer who submitted the order.
     */
    public function show(Order $order): View
    {
        $order->loadMissing('attachments');

        return view('public.orders.show', [
            'order' => $order,
        ]);
    }

    /**
     * Email the internal team about a new order without blocking the form.
     */
    private function notifyTeam(Order $order): void
    {
        try {
            $recipient = (string) config('loftide.email');

            if ($recipient !== '') {
                Mail::to($recipient)->send(new OrderReceivedMail($order->loadMissing('attachments')));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Email the customer a confirmation without blocking the form.
     */
    private function notifyCustomer(Order $order): void
    {
        try {
            Mail::to($order->email)->send(new OrderConfirmationMail($order));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
