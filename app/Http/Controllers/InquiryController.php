<?php

namespace App\Http\Controllers;

use App\Enums\InquiryStatus;
use App\Http\Requests\Inquiries\ReplyInquiryRequest;
use App\Mail\InquiryReplyMail;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    /**
     * Display a listing of client inquiries.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));
        $validStatus = InquiryStatus::tryFrom($statusFilter);

        $inquiries = Inquiry::query()
            ->with('replier')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->when($validStatus !== null, function ($query) use ($validStatus): void {
                $query->where('status', $validStatus);
            })
            ->latestFirst()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Inquiry::query()->count(),
            'unread' => Inquiry::query()->where('status', InquiryStatus::Unread)->count(),
            'read' => Inquiry::query()->where('status', InquiryStatus::Read)->count(),
            'replied' => Inquiry::query()->where('status', InquiryStatus::Replied)->count(),
            'archived' => Inquiry::query()->where('status', InquiryStatus::Archived)->count(),
        ];

        return view('inquiries.index', [
            'inquiries' => $inquiries,
            'counts' => $counts,
            'search' => $search,
            'activeStatus' => $validStatus?->value ?? 'all',
        ]);
    }

    /**
     * Display a specific inquiry and automatically mark unread items as read.
     */
    public function show(Inquiry $inquiry): View
    {
        if ($inquiry->status === InquiryStatus::Unread) {
            $inquiry->update([
                'status' => InquiryStatus::Read,
                'read_at' => now(),
            ]);
        }

        $inquiry->load('replier');

        return view('inquiries.show', [
            'inquiry' => $inquiry,
        ]);
    }

    /**
     * Send an email reply to the client inquiry.
     */
    public function reply(ReplyInquiryRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validated();

        Mail::to($inquiry->email)->send(new InquiryReplyMail(
            inquiry: $inquiry,
            replySubject: $validated['reply_subject'],
            replyBody: $validated['reply_body'],
            senderName: $request->user()?->name,
        ));

        $inquiry->update([
            'status' => InquiryStatus::Replied,
            'replied_by' => $request->user()?->id,
            'reply_subject' => $validated['reply_subject'],
            'reply_body' => $validated['reply_body'],
            'read_at' => $inquiry->read_at ?? now(),
            'replied_at' => now(),
        ]);

        return redirect()
            ->route('inquiries.show', $inquiry)
            ->with('status', "Balasan terkirim ke {$inquiry->email}.");
    }

    /**
     * Update the status of an inquiry (unread, read, archived).
     */
    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                InquiryStatus::Unread->value,
                InquiryStatus::Read->value,
                InquiryStatus::Archived->value,
            ])],
        ]);

        $newStatus = InquiryStatus::from($validated['status']);

        $inquiry->update([
            'status' => $newStatus,
            'read_at' => $newStatus === InquiryStatus::Unread ? null : ($inquiry->read_at ?? now()),
        ]);

        return back()->with('status', "Pertanyaan ditandai sebagai {$newStatus->label()}.");
    }

    /**
     * Remove the specified inquiry from storage.
     */
    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $sender = $inquiry->name;
        $inquiry->delete();

        return redirect()
            ->route('inquiries.index')
            ->with('status', "Pertanyaan dari {$sender} dihapus.");
    }
}
