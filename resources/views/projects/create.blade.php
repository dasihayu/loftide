<x-layouts.dashboard
    :title="'New Project - ' . config('app.name', 'Loftide')"
    section="Projects"
    heading="New Project"
    description="Add a new client case study or product build to the Loftide portfolio."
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

    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">
        @csrf
        @include('projects._form')
    </form>
</x-layouts.dashboard>
