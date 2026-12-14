<?php

namespace App\Http\Controllers;

use App\Enums\MessageSenderType;
use App\Enums\TicketStatus;
use App\Events\SupportMessageSent;
use App\Events\SupportTicketUpdated;
use App\Http\Requests\Support\SendSupportMessageRequest;
use App\Mail\SupportAgentRepliedMail;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\User;
use App\Support\SupportAttachmentPreviewer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class SupportDeskController extends Controller
{
    /**
     * Display the CS live support workspace (scoped to unassigned & own claimed tickets).
     */
    public function index(Request $request, ?SupportTicket $ticket = null): View
    {
        $user = $request->user();
        $filter = trim((string) $request->query('filter', 'active'));
        $search = trim((string) $request->query('search', ''));

        if ($ticket !== null) {
            $this->authorizeTicketVisibility($user, $ticket);
            $this->markCustomerMessagesRead($ticket, $user);
        }

        $tickets = $this->buildQueueQuery($user, $filter, $search)->get();

        $activeTicket = $ticket ?? $tickets->first();

        if ($activeTicket !== null && $ticket === null) {
            $this->markCustomerMessagesRead($activeTicket, $user);
        }

        $activeTicket?->load(['assignee', 'rating', 'messages.sender']);

        return view('support.index', [
            'tickets' => $tickets,
            'activeTicket' => $activeTicket,
            'counts' => $this->buildCounts($user),
            'activeFilter' => $filter,
            'search' => $search,
        ]);
    }

    /**
     * Display the CS live support workspace focused on a specific ticket.
     */
    public function show(Request $request, SupportTicket $ticket): View
    {
        return $this->index($request, $ticket);
    }

    /**
     * Return live JSON ticket queue & counts visible to the current CS agent.
     */
    public function queue(Request $request): JsonResponse
    {
        $user = $request->user();
        $filter = trim((string) $request->query('filter', 'active'));
        $search = trim((string) $request->query('search', ''));

        $tickets = $this->buildQueueQuery($user, $filter, $search)
            ->get()
            ->map(function (SupportTicket $item) use ($user, $filter, $search): array {
                return [
                    'id' => $item->id,
                    'ticket_code' => $item->ticket_code,
                    'public_token' => $item->public_token,
                    'subject' => $item->subject,
                    'customer_name' => $item->customerDisplayName(),
                    'customer_phone' => $item->customer_phone,
                    'status' => $item->status->value,
                    'status_label' => $item->status->label(),
                    'status_dot_class' => $item->status->dotClass(),
                    'status_text_class' => $item->status->textClass(),
                    'assigned_to' => $item->assigned_to,
                    'assignee_name' => $item->assignee?->name,
                    'is_claimed' => $item->isClaimed(),
                    'is_mine' => $item->isClaimedBy($user),
                    'rating_score' => $item->rating?->score,
                    'unread_count' => (int) ($item->unread_count ?? 0),
                    'last_message_human' => $item->last_message_at?->diffForHumans(short: true),
                    'show_url' => route('dashboard.support.show', array_filter([
                        'ticket' => $item,
                        'filter' => $filter,
                        'search' => $search !== '' ? $search : null,
                    ])),
                ];
            })
            ->values();

        return response()->json([
            'tickets' => $tickets,
            'counts' => $this->buildCounts($user),
            'active_filter' => $filter,
        ]);
    }

    /**
     * Return incremental messages & ticket metadata for CS workspace sync.
     */
    public function messages(Request $request, SupportTicket $ticket): JsonResponse
    {
        $user = $request->user();
        $this->authorizeTicketVisibility($user, $ticket);
        $this->markCustomerMessagesRead($ticket, $user);

        $afterId = max(0, (int) $request->query('after_id', 0));

        $messages = $ticket->messages()
            ->with(['sender', 'ticket'])
            ->when($afterId > 0, static function ($query) use ($afterId): void {
                $query->where('id', '>', $afterId);
            })
            ->get()
            ->map(static fn (SupportMessage $msg): array => $msg->toChatPayload())
            ->values();

        return response()->json([
            'messages' => $messages,
            'ticket' => $ticket->fresh(['assignee', 'rating'])?->toRealtimePayload(),
        ]);
    }

    /**
     * Serve or preview an attachment belonging to a visible ticket for the CS agent.
     */
    public function attachment(
        Request $request,
        SupportTicket $ticket,
        SupportMessage $message,
        SupportAttachmentPreviewer $previewer,
    ): BinaryFileResponse|JsonResponse {
        $this->authorizeTicketVisibility($request->user(), $ticket);
        abort_if($message->ticket_id !== $ticket->id || ! $message->hasAttachment(), 404);

        return $previewer->serve($request, $message);
    }

    /**
     * Atomically claim an unassigned support ticket for the authenticated CS agent.
     */
    public function claim(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $agent = $request->user();
        $this->authorizeTicketVisibility($agent, $ticket);

        if ($ticket->isClaimedBy($agent)) {
            return redirect()
                ->route('dashboard.support.show', $ticket)
                ->with('status', "Tiket {$ticket->ticket_code} sudah diklaim oleh Anda.");
        }

        $claimed = SupportTicket::query()
            ->whereKey($ticket->id)
            ->whereNull('assigned_to')
            ->update([
                'assigned_to' => $agent->id,
                'status' => $ticket->status === TicketStatus::Open
                    ? TicketStatus::InProgress->value
                    : $ticket->status->value,
                'last_message_at' => now(),
                'updated_at' => now(),
            ]);

        $ticket->refresh();

        if ($claimed === 0) {
            abort_if($ticket->isClaimedByAnother($agent), 403, 'Tiket ini sudah diklaim oleh CS lain.');

            return redirect()
                ->route('dashboard.support.show', $ticket)
                ->with('status', "Tiket {$ticket->ticket_code} sudah diklaim oleh Anda.");
        }

        $this->markCustomerMessagesRead($ticket, $agent);

        $systemMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => "{$agent->name} bergabung ke percakapan.",
        ]);

        $this->safeBroadcast(new SupportMessageSent($systemMessage));
        $this->safeBroadcast(new SupportTicketUpdated($ticket->fresh(['assignee', 'rating']), 'claimed'));

        return redirect()
            ->route('dashboard.support.show', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} berhasil diklaim. Anda sekarang dapat membalas pelanggan.");
    }

    /**
     * Send a realtime CS reply (with optional attachment) only after claiming the ticket.
     */
    public function sendMessage(SendSupportMessageRequest $request, SupportTicket $ticket): JsonResponse|RedirectResponse
    {
        $agent = $request->user();
        $this->authorizeTicketVisibility($agent, $ticket);

        if (! $ticket->isClaimedBy($agent)) {
            $errorMessage = 'Klaim tiket ini terlebih dahulu sebelum mengirim balasan.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $errorMessage], 422);
            }

            return back()->withErrors(['body' => $errorMessage]);
        }

        if (! $ticket->isChatOpen()) {
            $errorMessage = 'Tiket sudah ditutup. Buka kembali tiket sebelum membalas.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $errorMessage], 422);
            }

            return back()->withErrors(['body' => $errorMessage]);
        }

        $attachmentData = $this->storeAttachment($request, $ticket);

        $ticketUpdates = [
            'status' => TicketStatus::WaitingCustomer,
            'last_message_at' => now(),
        ];

        if ($ticket->first_response_at === null) {
            $ticketUpdates['first_response_at'] = now();
        }

        $ticket->update($ticketUpdates);
        $this->markCustomerMessagesRead($ticket, $agent);

        $message = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $agent->id,
            'body' => (string) ($request->validated('body') ?? ''),
            ...$attachmentData,
        ]);

        $freshTicket = $ticket->fresh(['assignee', 'rating']);
        $this->safeBroadcast(new SupportMessageSent($message));

        if ($freshTicket !== null) {
            $this->notifyCustomerAgentReply($freshTicket, $message);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message->toChatPayload(),
                'ticket' => $freshTicket?->toRealtimePayload(),
            ], 201);
        }

        return redirect()->route('dashboard.support.show', $ticket);
    }

    /**
     * Mark a claimed ticket as resolved and prompt the customer to rate the CS agent.
     */
    public function resolve(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $agent = $request->user();
        $this->authorizeTicketVisibility($agent, $ticket);

        if (! $ticket->isClaimedBy($agent)) {
            return back()->withErrors(['ticket' => 'Klaim tiket ini terlebih dahulu sebelum menandainya selesai.']);
        }

        $ticket->update([
            'first_response_at' => $ticket->first_response_at ?? now(),
            'resolved_at' => now(),
            'status' => TicketStatus::Resolved,
            'last_message_at' => now(),
        ]);

        $systemMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => 'Tiket ini telah ditandai selesai. Silakan berikan penilaian pengalaman Anda di bawah.',
        ]);

        $this->safeBroadcast(new SupportMessageSent($systemMessage));
        $this->safeBroadcast(new SupportTicketUpdated($ticket->fresh(['assignee', 'rating']), 'resolved'));

        return redirect()
            ->route('dashboard.support.show', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} ditandai selesai. Pelanggan diminta memberi penilaian.");
    }

    /**
     * Reopen a resolved or closed ticket claimed by the current CS agent.
     */
    public function reopen(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $agent = $request->user();
        $this->authorizeTicketVisibility($agent, $ticket);

        if (! $ticket->isClaimedBy($agent)) {
            return back()->withErrors(['ticket' => 'Klaim tiket ini terlebih dahulu sebelum membukanya kembali.']);
        }

        $ticket->update([
            'status' => TicketStatus::InProgress,
            'resolved_at' => null,
            'last_message_at' => now(),
        ]);

        $systemMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => "{$agent->name} membuka kembali tiket ini.",
        ]);

        $this->safeBroadcast(new SupportMessageSent($systemMessage));
        $this->safeBroadcast(new SupportTicketUpdated($ticket->fresh(['assignee', 'rating']), 'reopened'));

        return redirect()
            ->route('dashboard.support.show', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} dibuka kembali.");
    }

    /**
     * Toggle the authenticated CS agent's availability status.
     */
    public function toggleAvailability(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->update([
            'is_available' => ! $user->is_available,
        ]);

        $label = $user->is_available ? 'Online & Siap Menerima Chat' : 'Sedang Istirahat (Away)';

        return back()->with('status', "Status CS Anda sekarang {$label}.");
    }

    /**
     * Ensure the current agent is allowed to view/interact with the given ticket.
     */
    private function authorizeTicketVisibility(User $user, SupportTicket $ticket): void
    {
        abort_if($ticket->isClaimedByAnother($user), 403, 'Tiket ini sudah diklaim oleh CS lain.');
    }

    /**
     * Mark unread customer messages as read once the ticket is owned by the viewer.
     */
    private function markCustomerMessagesRead(SupportTicket $ticket, User $agent): void
    {
        if (! $ticket->isClaimedBy($agent)) {
            return;
        }

        $ticket->messages()
            ->where('sender_type', MessageSenderType::Customer)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Build the filtered ticket queue query scoped strictly to tickets visible to the user.
     *
     * @return Builder<SupportTicket>
     */
    private function buildQueueQuery(User $user, string $filter, string $search): Builder
    {
        return SupportTicket::query()
            ->visibleTo($user)
            ->with(['assignee', 'rating'])
            ->withCount([
                'messages as unread_count' => static function (Builder $query): void {
                    $query->where('sender_type', MessageSenderType::Customer)
                        ->whereNull('read_at');
                },
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('ticket_code', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'unassigned', static fn (Builder $query) => $query->unassigned())
            ->when($filter === 'mine', static fn (Builder $query) => $query->where('assigned_to', $user->id))
            ->when($filter === 'active', static fn (Builder $query) => $query->active())
            ->when($filter === 'resolved', static fn (Builder $query) => $query->where('status', TicketStatus::Resolved))
            ->when($filter === 'closed', static fn (Builder $query) => $query->where('status', TicketStatus::Closed))
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->limit(50);
    }

    /**
     * Compute tab counts scoped strictly to tickets visible to the current user.
     *
     * @return array{active: int, unassigned: int, mine: int, resolved: int, closed: int, all: int}
     */
    private function buildCounts(User $user): array
    {
        return [
            'active' => SupportTicket::query()->visibleTo($user)->active()->count(),
            'unassigned' => SupportTicket::query()->unassigned()->count(),
            'mine' => SupportTicket::query()->where('assigned_to', $user->id)->active()->count(),
            'resolved' => SupportTicket::query()->visibleTo($user)->where('status', TicketStatus::Resolved)->count(),
            'closed' => SupportTicket::query()->visibleTo($user)->where('status', TicketStatus::Closed)->count(),
            'all' => SupportTicket::query()->visibleTo($user)->count(),
        ];
    }

    /**
     * Persist an uploaded chat attachment onto the private local disk.
     *
     * @return array<string, mixed>
     */
    private function storeAttachment(SendSupportMessageRequest $request, SupportTicket $ticket): array
    {
        $file = $request->file('attachment');

        if ($file === null) {
            return [];
        }

        $path = $file->store("support/{$ticket->id}", 'local');

        if ($path === false) {
            return [];
        }

        return [
            'attachment_path' => $path,
            'attachment_name' => $file->getClientOriginalName(),
            'attachment_mime' => (string) $file->getClientMimeType(),
            'attachment_size' => (int) $file->getSize(),
        ];
    }

    /**
     * Email the customer when an agent replies, throttled to prevent inbox spam.
     */
    private function notifyCustomerAgentReply(SupportTicket $ticket, SupportMessage $message): void
    {
        $cooldownKey = "support_customer_reply_mail:{$ticket->id}";

        if (! Cache::add($cooldownKey, true, now()->addMinutes(3))) {
            return;
        }

        try {
            Mail::to($ticket->customer_email)->send(new SupportAgentRepliedMail($ticket, $message->loadMissing('sender')));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Safely broadcast Reverb events without crashing if the WebSocket daemon is stopped.
     */
    private function safeBroadcast(object $event): void
    {
        try {
            broadcast($event);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
