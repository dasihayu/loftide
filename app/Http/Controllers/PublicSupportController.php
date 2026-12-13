<?php

namespace App\Http\Controllers;

use App\Enums\MessageSenderType;
use App\Enums\ServicePackage;
use App\Enums\TicketStatus;
use App\Events\SupportMessageSent;
use App\Events\SupportTicketUpdated;
use App\Http\Requests\Support\CreateSupportTicketRequest;
use App\Http\Requests\Support\SendSupportMessageRequest;
use App\Http\Requests\Support\StoreSupportRatingRequest;
use App\Models\SupportMessage;
use App\Models\SupportRating;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;
use Throwable;

class PublicSupportController extends Controller
{
    public const TICKET_COOKIE = 'loftide_support_token';

    /**
     * Display the dedicated Support Center & New Ticket creation page.
     */
    public function index(Request $request): View
    {
        $cookieToken = (string) $request->cookie(self::TICKET_COOKIE, '');
        $activeTicket = $cookieToken !== ''
            ? SupportTicket::query()->where('public_token', $cookieToken)->first()
            : null;

        $availableAgentsCount = User::query()->where('is_available', true)->count();

        return view('public.support.index', [
            'activeTicket' => $activeTicket,
            'availableAgentsCount' => $availableAgentsCount,
            'packageOptions' => ServicePackage::options(),
            'categories' => CreateSupportTicketRequest::CATEGORIES,
        ]);
    }

    /**
     * Create a new guest support ticket using email & phone number (no login required).
     */
    public function store(CreateSupportTicketRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $ticket = SupportTicket::query()->create([
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'category' => $validated['category'],
            'package' => $validated['package'] ?? ServicePackage::BelumYakin->value,
            'subject' => $validated['subject'],
            'status' => TicketStatus::Open,
            'last_message_at' => now(),
        ]);

        SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => "Ticket {$ticket->ticket_code} opened. A Loftide support specialist will join shortly.",
        ]);

        $firstMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => $validated['message'],
        ]);

        $this->safeBroadcast(new SupportTicketUpdated($ticket, 'created'));
        $this->safeBroadcast(new SupportMessageSent($firstMessage));

        Cookie::queue(cookie(self::TICKET_COOKIE, $ticket->public_token, 60 * 24 * 30, '/', null, null, true));

        return redirect()->route('support.show', $ticket);
    }

    /**
     * Display the customer realtime chat room for a specific ticket token.
     */
    public function show(SupportTicket $ticket): View
    {
        $ticket->load(['assignee', 'rating', 'messages.sender']);

        Cookie::queue(cookie(self::TICKET_COOKIE, $ticket->public_token, 60 * 24 * 30, '/', null, null, true));

        return view('public.support.show', [
            'ticket' => $ticket,
            'ratingTags' => SupportRating::AVAILABLE_TAGS,
        ]);
    }

    /**
     * Return incremental messages & ticket status for sync/fallback.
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
     * Store a new message sent by the guest customer.
     */
    public function sendMessage(SendSupportMessageRequest $request, SupportTicket $ticket): JsonResponse|RedirectResponse
    {
        if (! $ticket->isChatOpen()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'This ticket is closed. Please open a new ticket to continue.',
                ], 422);
            }

            return back()->withErrors(['body' => 'This ticket is closed.']);
        }

        $message = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => $request->validated('body'),
        ]);

        $nextStatus = $ticket->assigned_to !== null ? TicketStatus::InProgress : TicketStatus::Open;
        $ticket->update([
            'status' => $nextStatus,
            'resolved_at' => $ticket->status === TicketStatus::Resolved ? null : $ticket->resolved_at,
            'last_message_at' => now(),
        ]);

        $this->safeBroadcast(new SupportMessageSent($message));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message->toChatPayload(),
                'ticket' => $ticket->fresh(['assignee', 'rating'])?->toRealtimePayload(),
            ], 201);
        }

        return redirect()->route('support.show', $ticket);
    }

    /**
     * Store the customer's CS rating once a ticket is resolved.
     */
    public function storeRating(StoreSupportRatingRequest $request, SupportTicket $ticket): JsonResponse|RedirectResponse
    {
        if (! $ticket->canBeRated()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'This ticket cannot be rated right now.',
                ], 422);
            }

            return back()->withErrors(['score' => 'This ticket cannot be rated right now.']);
        }

        $validated = $request->validated();

        $rating = SupportRating::query()->create([
            'ticket_id' => $ticket->id,
            'agent_id' => $ticket->assigned_to,
            'score' => $validated['score'],
            'tags' => $validated['tags'] ?? [],
            'feedback' => $validated['feedback'] ?? null,
            'rated_at' => now(),
        ]);

        $ticket->update([
            'status' => TicketStatus::Closed,
            'last_message_at' => now(),
        ]);

        $systemMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::System,
            'body' => "Customer rated this support session {$rating->score}/5 stars. Ticket closed.",
        ]);

        $this->safeBroadcast(new SupportMessageSent($systemMessage));
        $this->safeBroadcast(new SupportTicketUpdated($ticket->fresh(['assignee', 'rating']), 'rated'));

        if ($request->expectsJson()) {
            return response()->json([
                'rating' => [
                    'score' => $rating->score,
                    'tags' => $rating->tags,
                    'feedback' => $rating->feedback,
                ],
                'message' => $systemMessage->toChatPayload(),
                'ticket' => $ticket->fresh(['assignee', 'rating'])?->toRealtimePayload(),
            ], 201);
        }

        return redirect()
            ->route('support.show', $ticket)
            ->with('status', 'Terima kasih sudah memberi penilaian untuk tim dukungan kami!');
    }

    /**
     * Broadcast an event via Reverb without failing HTTP requests if the daemon is offline.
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
