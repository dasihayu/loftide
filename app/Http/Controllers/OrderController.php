<?php

namespace App\Http\Controllers;

use App\Enums\MessageSenderType;
use App\Enums\OrderStatus;
use App\Enums\ServicePackage;
use App\Enums\TicketStatus;
use App\Models\Order;
use App\Models\OrderAttachment;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    /**
     * Display the order pipeline with package, status, and search filters.
     */
    public function index(Request $request): View
    {
        $filters = $this->resolveFilters($request);

        $orders = $this->filteredQuery($filters)
            ->withCount('attachments')
            ->latestFirst()
            ->paginate(15)
            ->withQueryString();

        $counts = ['all' => Order::query()->count()];

        foreach (OrderStatus::cases() as $status) {
            $counts[$status->value] = Order::query()->where('status', $status)->count();
        }

        return view('orders.index', [
            'orders' => $orders,
            'filters' => $filters,
            'counts' => $counts,
            'packageOptions' => ServicePackage::options(),
            'statusOptions' => OrderStatus::options(),
        ]);
    }

    /**
     * Display a single order with its attachments and internal note.
     */
    public function show(Order $order): View
    {
        $order->load(['attachments', 'supportTickets']);

        return view('orders.show', [
            'order' => $order,
            'statusOptions' => OrderStatus::options(),
        ]);
    }

    /**
     * Update the order pipeline status.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $newStatus = OrderStatus::from($validated['status']);

        $order->update(['status' => $newStatus]);

        return back()->with('status', "Pesanan {$order->reference_code} ditandai sebagai {$newStatus->label()}.");
    }

    /**
     * Save the internal staff note shown only on the dashboard.
     */
    public function updateNote(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'internal_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $note = trim((string) ($validated['internal_note'] ?? ''));

        $order->update(['internal_note' => $note !== '' ? $note : null]);

        return back()->with('status', "Catatan internal {$order->reference_code} disimpan.");
    }

    /**
     * Export the filtered order list as a CSV file.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->resolveFilters($request);
        $orders = $this->filteredQuery($filters)->latestFirst()->get();
        $filename = 'loftide-pesanan-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($orders): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                return;
            }

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Kode',
                'Nama',
                'Email',
                'WhatsApp',
                'Paket',
                'Anggaran',
                'Target Selesai',
                'Status',
                'Sumber',
                'Tanggal Masuk',
            ]);

            foreach ($orders as $order) {
                fputcsv($output, [
                    $this->csvCell($order->reference_code),
                    $this->csvCell($order->name),
                    $this->csvCell($order->email),
                    $this->csvCell($order->whatsapp),
                    $this->csvCell($order->packageLabel()),
                    $this->csvCell((string) config("packages.budget_ranges.{$order->budget_range}", $order->budget_range)),
                    $this->csvCell($order->target_date?->format('Y-m-d')),
                    $this->csvCell($order->statusLabel()),
                    $this->csvCell($order->source),
                    $this->csvCell($order->created_at?->format('Y-m-d H:i')),
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Download a private order attachment (authenticated staff only).
     */
    public function attachment(Order $order, OrderAttachment $attachment): BinaryFileResponse
    {
        abort_if($attachment->order_id !== $order->id, 404);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($attachment->path), 404);

        return response()->download(
            $disk->path($attachment->path),
            $attachment->original_name,
            ['Content-Type' => $attachment->mime_type],
        );
    }

    /**
     * Convert an order into a support ticket, reusing any ticket already linked.
     */
    public function createTicket(Request $request, Order $order): RedirectResponse
    {
        $existing = $order->supportTickets()->latest('id')->first();

        if ($existing !== null) {
            if ($request->user() !== null && $existing->isClaimedByAnother($request->user())) {
                return redirect()
                    ->route('orders.show', $order)
                    ->with('status', "Pesanan {$order->reference_code} sudah memiliki tiket {$existing->ticket_code} yang sedang ditangani CS lain.");
            }

            return redirect()
                ->route('dashboard.support.show', $existing)
                ->with('status', "Pesanan {$order->reference_code} sudah memiliki tiket {$existing->ticket_code}.");
        }

        $ticket = SupportTicket::query()->create([
            'customer_name' => $order->name,
            'customer_email' => $order->email,
            'customer_phone' => $order->whatsapp ?: '-',
            'category' => 'Project Inquiry',
            'package' => $order->package,
            'order_id' => $order->id,
            'subject' => Str::limit("Pesanan {$order->reference_code}: {$order->goal}", 180),
            'status' => TicketStatus::Open,
            'last_message_at' => now(),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => "Tiket {$ticket->ticket_code} dibuat dari pesanan {$order->reference_code}. Lanjutkan diskusi lingkup di sini.",
        ]);

        return redirect()
            ->route('dashboard.support.show', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} dibuat dari pesanan {$order->reference_code}.");
    }

    /**
     * Normalize the list filters from the query string.
     *
     * @return array{package: string, status: string, search: string}
     */
    private function resolveFilters(Request $request): array
    {
        $package = (string) $request->query('package', 'all');
        $status = (string) $request->query('status', 'all');

        return [
            'package' => ServicePackage::tryFrom($package)?->value ?? 'all',
            'status' => OrderStatus::tryFrom($status)?->value ?? 'all',
            'search' => trim((string) $request->query('search', '')),
        ];
    }

    /**
     * Apply the resolved filters to the order query.
     *
     * @param  array{package: string, status: string, search: string}  $filters
     * @return Builder<Order>
     */
    private function filteredQuery(array $filters): Builder
    {
        return Order::query()
            ->when($filters['package'] !== 'all', static function (Builder $query) use ($filters): void {
                $query->where('package', $filters['package']);
            })
            ->when($filters['status'] !== 'all', static function (Builder $query) use ($filters): void {
                $query->where('status', $filters['status']);
            })
            ->when($filters['search'] !== '', static function (Builder $query) use ($filters): void {
                $search = $filters['search'];
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('reference_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('goal', 'like', "%{$search}%");
                });
            });
    }

    /**
     * Guard CSV cells against spreadsheet formula injection.
     */
    private function csvCell(?string $value): string
    {
        $value = (string) $value;

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }
}
