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
use App\Mail\SupportCustomerReplyAlertMail;
use App\Mail\SupportTicketCreatedMail;
use App\Mail\SupportTicketNewAlertMail;
use App\Models\SiteSetting;
use App\Models\SupportMessage;
use App\Models\SupportRating;
use App\Models\SupportTicket;
use App\Models\User;
use App\Support\SupportAttachmentPreviewer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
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
            'body' => "Tiket {$ticket->ticket_code} dibuka. Spesialis dukungan Loftide akan segera bergabung.",
        ]);

        $firstMessage = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => $validated['message'],
        ]);

        $this->safeBroadcast(new SupportTicketUpdated($ticket, 'created'));
        $this->safeBroadcast(new SupportMessageSent($firstMessage));

        $this->notifyCustomerTicketCreated($ticket);
        $this->notifyAgentsNewTicket($ticket, $firstMessage);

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
     * Store a new message (with optional file attachment) sent by the guest customer.
     */
    public function sendMessage(SendSupportMessageRequest $request, SupportTicket $ticket): JsonResponse|RedirectResponse
    {
        if (! $ticket->isChatOpen()) {
            $errorMessage = 'Tiket ini sudah ditutup. Silakan buka tiket baru untuk melanjutkan.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $errorMessage], 422);
            }

            return back()->withErrors(['body' => $errorMessage]);
        }

        $attachmentData = $this->storeAttachment($request, $ticket);

        $message = SupportMessage::query()->create([
            'ticket_id' => $ticket->id,
            'sender_type' => MessageSenderType::Customer,
            'body' => (string) ($request->validated('body') ?? ''),
            ...$attachmentData,
        ]);

        $nextStatus = $ticket->assigned_to !== null ? TicketStatus::InProgress : TicketStatus::Open;
        $ticket->update([
            'status' => $nextStatus,
            'resolved_at' => $ticket->status === TicketStatus::Resolved ? null : $ticket->resolved_at,
            'last_message_at' => now(),
        ]);

        $freshTicket = $ticket->fresh(['assignee', 'rating']);
        $this->safeBroadcast(new SupportMessageSent($message));

        if ($freshTicket !== null) {
            $this->notifyAgentsCustomerReply($freshTicket, $message);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message->toChatPayload(),
                'ticket' => $freshTicket?->toRealtimePayload(),
            ], 201);
        }

        return redirect()->route('support.show', $ticket);
    }

    /**
     * Serve or preview an attachment belonging to this ticket for the guest customer.
     */
    public function attachment(
        Request $request,
        SupportTicket $ticket,
        SupportMessage $message,
        SupportAttachmentPreviewer $previewer,
    ): BinaryFileResponse|JsonResponse {
        abort_if($message->ticket_id !== $ticket->id || ! $message->hasAttachment(), 404);

        return $previewer->serve($request, $message);
    }

    /**
     * Store the customer's CS rating once a ticket is resolved.
     */
    public function storeRating(StoreSupportRatingRequest $request, SupportTicket $ticket): JsonResponse|RedirectResponse
    {
        if (! $ticket->canBeRated()) {
            $errorMessage = 'Tiket ini belum bisa diberi penilaian saat ini.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $errorMessage], 422);
            }

            return back()->withErrors(['score' => $errorMessage]);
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
            'body' => "Pelanggan memberi penilaian {$rating->score}/5 bintang. Tiket ditutup.",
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
     * Email the customer their private support ticket link without blocking the request.
     */
    private function notifyCustomerTicketCreated(SupportTicket $ticket): void
    {
        try {
            Mail::to($ticket->customer_email)->send(new SupportTicketCreatedMail($ticket));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Email available CS agents (or studio fallback email) when a new ticket arrives.
     */
    private function notifyAgentsNewTicket(SupportTicket $ticket, SupportMessage $firstMessage): void
    {
        try {
            $recipients = $this->availableAgentEmails();

            if ($recipients !== []) {
                Mail::to($recipients)->send(new SupportTicketNewAlertMail($ticket, $firstMessage));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Email the assigned CS (or available agents if unclaimed) when a customer replies, throttled per ticket.
     */
    private function notifyAgentsCustomerReply(SupportTicket $ticket, SupportMessage $message): void
    {
        $cooldownKey = "support_agent_reply_mail:{$ticket->id}";

        if (! Cache::add($cooldownKey, true, now()->addMinutes(3))) {
            return;
        }

        try {
            $recipients = $ticket->assignee?->email
                ? [$ticket->assignee->email]
                : $this->availableAgentEmails();

            if ($recipients !== []) {
                Mail::to($recipients)->send(new SupportCustomerReplyAlertMail($ticket, $message));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Resolve email addresses of online CS/staff agents, falling back to the studio contact email.
     *
     * @return list<string>
     */
    private function availableAgentEmails(): array
    {
        $emails = User::query()
            ->where('is_available', true)
            ->pluck('email')
            ->filter(static fn (?string $email): bool => filled($email))
            ->unique()
            ->values()
            ->all();

        if ($emails !== []) {
            return $emails;
        }

        $fallback = trim((string) (SiteSetting::current()->contact_email ?: config('loftide.email', '')));

        return $fallback !== '' ? [$fallback] : [];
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
