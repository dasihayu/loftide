<x-layouts.dashboard
    :title="'New Blog Post - ' . config('app.name', 'Loftide')"
    section="Blog Posts"
    heading="New Blog Post"
    description="Draft and publish an engineering article or studio update for loftide.com."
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
            &larr; Back to Blog Posts
        </a>
    </x-slot:actions>

    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" data-unsaved-guard>
        @csrf
        @include('posts._form')
    </form>
</x-layouts.dashboard>
