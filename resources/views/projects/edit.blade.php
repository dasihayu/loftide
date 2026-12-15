<x-layouts.dashboard
    :title="'Edit ' . $project->title . ' - ' . config('app.name', 'Loftide')"
    section="Projects"
    heading="Edit Proyek"
    :description="'Updating /projects/' . $project->slug"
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

    <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data" data-unsaved-guard>
        @csrf
        @method('PUT')
        @include('projects._form')
    </form>
</x-layouts.dashboard>
