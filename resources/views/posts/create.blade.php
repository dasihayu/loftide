<x-layouts.dashboard
    :title="'Artikel Baru - ' . config('app.name', 'Loftide')"
    section="Blog Posts"
    heading="Artikel Baru"
    description="Tulis dan publikasikan artikel engineering atau kabar studio untuk loftide.com."
    active="blog"
>
    <x-slot:actions>
        <span
            data-unsaved-badge
            class="hidden items-center gap-1.5 rounded-lg border border-danger/25 bg-danger-soft px-2.5 py-1.5 font-mono text-xs font-medium text-danger"
        >
            <span class="h-1.5 w-1.5 rounded-full bg-danger"></span>
            Unsaved changes
        </span>
        <a
            href="{{ route('posts.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <x-icon.arrow direction="left" />
            <span>Kembali ke Artikel Blog</span>
        </a>
    </x-slot:actions>

    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" data-unsaved-guard>
        @csrf
        @include('posts._form')
    </form>
</x-layouts.dashboard>
