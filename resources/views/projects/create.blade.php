<x-layouts.dashboard
    :title="'Proyek Baru - ' . config('app.name', 'Loftide')"
    section="Projects"
    heading="Proyek Baru"
    description="Add a new client case study or product build to the Loftide portfolio."
    active="projects"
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
            href="{{ route('projects.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <x-icon.arrow direction="left" />
            <span>Kembali ke Proyek</span>
        </a>
    </x-slot:actions>

    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" data-unsaved-guard>
        @csrf
        @include('projects._form')
    </form>
</x-layouts.dashboard>
