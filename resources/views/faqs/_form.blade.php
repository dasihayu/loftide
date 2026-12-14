@php
    $inputClass = 'mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20';
    $labelClass = 'block text-xs font-medium uppercase tracking-wider text-ink-muted';
@endphp

<div class="space-y-5">
    <div>
        <label for="faq-question" class="{{ $labelClass }}">
            Pertanyaan <span class="text-danger">*</span>
        </label>
        <input
            id="faq-question"
            name="question"
            type="text"
            required
            maxlength="255"
            value="{{ old('question', $faq->question) }}"
            placeholder="Contoh: Apakah saya langsung bayar saat mengirim form pesanan?"
            class="{{ $inputClass }}"
        >
        @error('question')
            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="faq-answer" class="{{ $labelClass }}">
            Jawaban <span class="text-danger">*</span>
        </label>
        <textarea
            id="faq-answer"
            name="answer"
            rows="5"
            required
            maxlength="2000"
            placeholder="Tuliskan jawaban yang singkat, jujur, dan mudah dipahami klien..."
            class="{{ $inputClass }} resize-y leading-relaxed"
        >{{ old('answer', $faq->answer) }}</textarea>
        @error('answer')
            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="faq-sort-order" class="{{ $labelClass }}">
                Urutan Tampil
            </label>
            <input
                id="faq-sort-order"
                name="sort_order"
                type="number"
                min="0"
                max="9999"
                value="{{ old('sort_order', $faq->sort_order ?? 1) }}"
                class="{{ $inputClass }} font-mono"
            >
            <p class="mt-1 text-xs text-ink-muted">Angka lebih kecil tampil lebih atas di situs publik.</p>
            @error('sort_order')
                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-end">
            <label class="flex w-full cursor-pointer items-start gap-3 rounded-xl border border-line bg-surface-subtle p-3.5">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $faq->exists ? $faq->is_active : true))
                    class="mt-0.5 h-4 w-4 rounded border-line-strong accent-primary"
                >
                <span>
                    <span class="block text-sm font-medium text-ink">Tampilkan di situs publik</span>
                    <span class="mt-0.5 block text-xs text-ink-muted">Hilangkan centang jika ingin menyimpan sebagai draf.</span>
                </span>
            </label>
        </div>
    </div>
</div>
