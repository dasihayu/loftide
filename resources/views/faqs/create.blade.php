<x-layouts.dashboard
    :title="'FAQ Baru - ' . config('app.name', 'Loftide')"
    section="Publikasi"
    heading="Tambah FAQ Baru"
    description="Tambahkan pertanyaan yang sering diajukan oleh calon klien sebelum memesan."
    active="faqs"
>
    <x-slot:actions>
        <a
            href="{{ route('faqs.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <x-icon.arrow direction="left" />
            <span>Kembali ke Daftar FAQ</span>
        </a>
    </x-slot:actions>

    <form method="POST" action="{{ route('faqs.store') }}" class="max-w-3xl">
        @csrf

        <x-dashboard.panel
            title="Detail FAQ"
            subtitle="FAQ aktif langsung muncul sebelum bagian CTA di beranda dan halaman layanan."
        >
            @include('faqs._form')

            <div class="mt-6 flex items-center justify-end gap-3 border-t border-line pt-5">
                <a
                    href="{{ route('faqs.index') }}"
                    class="rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="cursor-pointer rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover"
                >
                    Simpan FAQ
                </button>
            </div>
        </x-dashboard.panel>
    </form>
</x-layouts.dashboard>
