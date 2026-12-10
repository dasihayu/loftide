<x-layouts.dashboard
    :title="'Edit ' . $project->title . ' - ' . config('app.name', 'Loftide')"
    section="Projects"
    heading="Edit Project"
    :description="'Updating /projects/' . $project->slug"
    active="projects"
>
    <x-slot:actions>
        <a
            href="{{ route('projects.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            &larr; Back to Projects
        </a>
    </x-slot:actions>

    <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('projects._form')
    </form>
</x-layouts.dashboard>
