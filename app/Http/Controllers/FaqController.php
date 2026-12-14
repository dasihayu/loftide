<?php

namespace App\Http\Controllers;

use App\Http\Requests\Faqs\StoreFaqRequest;
use App\Http\Requests\Faqs\UpdateFaqRequest;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    /**
     * Display a listing of FAQs in the admin dashboard.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));
        $activeStatus = in_array($statusFilter, ['active', 'inactive'], true) ? $statusFilter : 'all';

        $faqs = Faq::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->when($activeStatus === 'active', function ($query): void {
                $query->where('is_active', true);
            })
            ->when($activeStatus === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Faq::query()->count(),
            'active' => Faq::query()->where('is_active', true)->count(),
            'inactive' => Faq::query()->where('is_active', false)->count(),
        ];

        return view('faqs.index', [
            'faqs' => $faqs,
            'counts' => $counts,
            'search' => $search,
            'activeStatus' => $activeStatus,
        ]);
    }

    /**
     * Show the form for creating a new FAQ.
     */
    public function create(): View
    {
        return view('faqs.create', [
            'faq' => new Faq([
                'sort_order' => (int) Faq::query()->max('sort_order') + 1,
                'is_active' => true,
            ]),
        ]);
    }

    /**
     * Store a newly created FAQ in storage.
     */
    public function store(StoreFaqRequest $request): RedirectResponse
    {
        $faq = Faq::query()->create($request->validated());

        return redirect()
            ->route('faqs.index')
            ->with('status', "FAQ \"{$faq->question}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified FAQ.
     */
    public function edit(Faq $faq): View
    {
        return view('faqs.edit', [
            'faq' => $faq,
        ]);
    }

    /**
     * Update the specified FAQ in storage.
     */
    public function update(UpdateFaqRequest $request, Faq $faq): RedirectResponse
    {
        $faq->update($request->validated());

        return redirect()
            ->route('faqs.index')
            ->with('status', "FAQ \"{$faq->question}\" berhasil diperbarui.");
    }

    /**
     * Toggle the active visibility state of an FAQ item.
     */
    public function toggleActive(Faq $faq): RedirectResponse
    {
        $faq->update([
            'is_active' => ! $faq->is_active,
        ]);

        $label = $faq->is_active ? 'ditampilkan di situs publik' : 'disembunyikan dari situs publik';

        return back()->with('status', "FAQ \"{$faq->question}\" sekarang {$label}.");
    }

    /**
     * Remove the specified FAQ from storage.
     */
    public function destroy(Faq $faq): RedirectResponse
    {
        $question = $faq->question;
        $faq->delete();

        return redirect()
            ->route('faqs.index')
            ->with('status', "FAQ \"{$question}\" berhasil dihapus.");
    }
}
