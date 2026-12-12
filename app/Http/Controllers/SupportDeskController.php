<?php

namespace App\Http\Controllers;

use App\Enums\MessageSenderType;
use App\Enums\TicketStatus;
use App\Events\SupportMessageSent;
use App\Events\SupportTicketUpdated;
use App\Http\Requests\Support\SendSupportMessageRequest;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class SupportDeskController extends Controller
{
    /**
     * Display the CS live support workspace.
     */
    public function index(Request $request, ?SupportTicket $ticket = null): View
    {
        $user = $request->user();
        $filter = trim((string) $request->query('filter', 'active'));
        $search = trim((string) $request->query('search', ''));

        $tickets = SupportTicket::query()
            ->with(['assignee', 'rating'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('ticket_code', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'unassigned', static fn ($query) => $query->unassigned())
            ->when($filter === 'mine', static fn ($query) => $query->where('assigned_to', $user?->id))
            ->when($filter === 'active', static fn ($query) => $query->active())
            ->when($filter === 'resolved', static fn ($query) => $query->where('status', TicketStatus::Resolved))
            ->when($filter === 'closed', static fn ($query) => $query->where('status', TicketStatus::Closed))
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $activeTicket = $ticket ?? $tickets->first();
        $activeTicket?->load(['assignee', 'rating', 'messages.sender']);

        $counts = [
            'active' => SupportTicket::query()->active()->count(),
            'unassigned' => SupportTicket::query()->unassigned()->count(),
            'mine' => SupportTicket::query()->where('assigned_to', $user?->id)->active()->count(),
            'resolved' => SupportTicket::query()->where('status', TicketStatus::Resolved)->count(),
            'closed' => SupportTicket::query()->where('status', TicketStatus::Closed)->count(),
            'all' => SupportTicket::query()->count(),
        ];

        return view('support.index', [
            'tickets' => $tickets,
            'activeTicket' => $activeTicket,
            'counts' => $counts,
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
     * Return incremental messages & ticket metadata for CS workspace sync.
     */
    public function messages(Request $request, SupportTicket $ticket): JsonResponse
    {
        $afterId = max(0, (int) $request->query('after_id', 0));

        $messages = $ticket->messages()
            ->with('sender')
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
     * Claim an unassigned or existing support ticket for the authenticated CS agent.
     */
    public function claim(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $agent = $request->user();

        $ticket->update([
            'assigned_to' => $agent->id,
            'status' => $ticket->status === TicketStatus::Open ? TicketStatus::InProgress : $ticket->status,
            'last_message_at' => now(),
        ]);

        $systemMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => "{$agent->name} joined the conversation.",
        ]);

        $this->safeBroadcast(new SupportMessageSent($systemMessage));
        $this->safeBroadcast(new SupportTicketUpdated($ticket->fresh(['assignee', 'rating']), 'claimed'));

        return redirect()
            ->route('dashboard.support.show', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} ditugaskan ke Anda.");
    }

    /**
     * Send a realtime CS reply to the customer inside a ticket.
     */
    public function sendMessage(SendSupportMessageRequest $request, SupportTicket $ticket): JsonResponse|RedirectResponse
    {
        $agent = $request->user();

        if (! $ticket->isChatOpen()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ticket is closed. Reopen it before replying.'], 422);
            }

            return back()->withErrors(['body' => 'Ticket is closed. Reopen it before replying.']);
        }

        $ticketUpdates = [
            'status' => TicketStatus::WaitingCustomer,
            'last_message_at' => now(),
        ];

        if ($ticket->assigned_to === null) {
            $ticketUpdates['assigned_to'] = $agent->id;
        }

        if ($ticket->first_response_at === null) {
            $ticketUpdates['first_response_at'] = now();
        }

        $ticket->update($ticketUpdates);

        $message = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Agent,
            'sender_id' => $agent->id,
            'body' => $request->validated('body'),
        ]);

        $this->safeBroadcast(new SupportMessageSent($message));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message->toChatPayload(),
                'ticket' => $ticket->fresh(['assignee', 'rating'])?->toRealtimePayload(),
            ], 201);
        }

        return redirect()->route('dashboard.support.show', $ticket);
    }

    /**
     * Mark a ticket as resolved and prompt the customer to rate the CS agent.
     */
    public function resolve(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $agent = $request->user();

        $ticket->update([
            'assigned_to' => $ticket->assigned_to ?? $agent->id,
            'first_response_at' => $ticket->first_response_at ?? now(),
            'resolved_at' => now(),
            'status' => TicketStatus::Resolved,
            'last_message_at' => now(),
        ]);

        $systemMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => 'This ticket has been marked as resolved. Please rate your experience below.',
        ]);

        $this->safeBroadcast(new SupportMessageSent($systemMessage));
        $this->safeBroadcast(new SupportTicketUpdated($ticket->fresh(['assignee', 'rating']), 'resolved'));

        return redirect()
            ->route('dashboard.support.show', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} ditandai selesai. Pelanggan diminta memberi penilaian.");
    }

    /**
     * Reopen a resolved or closed ticket.
     */
    public function reopen(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $agent = $request->user();

        $ticket->update([
            'assigned_to' => $ticket->assigned_to ?? $agent->id,
            'status' => TicketStatus::InProgress,
            'resolved_at' => null,
            'last_message_at' => now(),
        ]);

        $systemMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => "{$agent->name} reopened this ticket.",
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

        $label = $user->is_available ? 'Online & Accepting Chats' : 'Away';

        return back()->with('status', "Status CS Anda sekarang {$label}.");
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
