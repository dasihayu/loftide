@php
    $isEditing = $project->exists;
    $selectedStatus = old('status', $project->status?->value ?? \App\Enums\ProjectStatus::Draft->value);
    $coverUrl = $project->coverImageUrl();
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    {{-- Left 8 Columns: Core Details & Case Study --}}
    <div class="space-y-6 lg:col-span-8">
        <x-dashboard.panel
            title="Project Details"
            subtitle="Core identity, client metadata, and case study narrative."
        >
            <div class="space-y-5">
                <div>
                    <label for="title" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Project Title <span class="text-danger">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title', $project->title) }}"
                        required
                        autofocus
                        data-slug-source
                        placeholder="e.g. KaryaPay Merchant Portal & Core API"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    @error('title')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        URL Slug
                    </label>
                    <div class="mt-1.5 flex overflow-hidden rounded-lg border border-line bg-surface focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                        <span class="flex items-center border-r border-line bg-surface-subtle px-3 font-mono text-xs text-ink-muted">
                            /projects/
                        </span>
                        <input
                            id="slug"
                            name="slug"
                            type="text"
                            value="{{ old('slug', $project->slug) }}"
                            data-slug-target
                            data-slug-locked="{{ $isEditing ? 'true' : 'false' }}"
                            placeholder="auto-generated-from-title"
                            class="block w-full bg-surface px-3 py-2 font-mono text-sm text-ink outline-none placeholder:text-ink-muted/60"
                        >
                    </div>
                    <p class="mt-1 text-xs text-ink-muted">
                        Leave empty to auto-generate from the project title.
                    </p>
                    @error('slug')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="client_name" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Client Name
                        </label>
                        <input
                            id="client_name"
                            name="client_name"
                            type="text"
                            value="{{ old('client_name', $project->client_name) }}"
                            placeholder="e.g. PT KaryaPay Digital"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('client_name')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Category
                        </label>
                        <input
                            id="category"
                            name="category"
                            type="text"
                            list="project-category-options"
                            value="{{ old('category', $project->category) }}"
                            placeholder="e.g. FinTech, SaaS, Logistics"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        <datalist id="project-category-options">
                            <option value="FinTech"></option>
                            <option value="HealthTech"></option>
                            <option value="Logistics"></option>
                            <option value="SaaS"></option>
                            <option value="Enterprise Web"></option>
                            <option value="Mobile App"></option>
                            <option value="E-Commerce"></option>
                        </datalist>
                        @error('category')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="summary" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Short Summary
                    </label>
                    <textarea
                        id="summary"
                        name="summary"
                        rows="3"
                        maxlength="500"
                        placeholder="One or two crisp sentences describing the system built and measurable impact."
                        class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >{{ old('summary', $project->summary) }}</textarea>
                    @error('summary')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Case Study Narrative
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="8"
                        placeholder="Detail the problem statement, architecture decisions, delivery milestones, and results..."
                        class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </x-dashboard.panel>

        <x-dashboard.panel
            title="Technical Stack & Links"
            subtitle="Technologies used and public reference URLs."
        >
            <div class="space-y-5">
                <div>
                    <label for="tech_stack_input" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Tech Stack
                    </label>
                    <input
                        id="tech_stack_input"
                        name="tech_stack_input"
                        type="text"
                        value="{{ old('tech_stack_input', $project->techStackAsString()) }}"
                        placeholder="Laravel, PostgreSQL, Redis, Tailwind CSS"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    <p class="mt-1 text-xs text-ink-muted">
                        Separate each technology with a comma (up to 15 tags).
                    </p>
                    @error('tech_stack')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                    @error('tech_stack.*')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="live_url" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Live URL
                        </label>
                        <input
                            id="live_url"
                            name="live_url"
                            type="url"
                            value="{{ old('live_url', $project->live_url) }}"
                            placeholder="https://client-project.com"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('live_url')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="repository_url" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Repository URL
                        </label>
                        <input
                            id="repository_url"
                            name="repository_url"
                            type="url"
                            value="{{ old('repository_url', $project->repository_url) }}"
                            placeholder="https://github.com/loftide/project"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('repository_url')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </x-dashboard.panel>
    </div>

    {{-- Right 4 Columns: Publishing & Media --}}
    <div class="space-y-6 lg:col-span-4">
        <x-dashboard.panel
            title="Publishing"
            subtitle="Visibility and landing page order."
        >
            <div class="space-y-4">
                <div>
                    <label for="status" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected($selectedStatus === $statusOption->value)>
                                {{ $statusOption->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Display Order
                    </label>
                    <input
                        id="sort_order"
                        name="sort_order"
                        type="number"
                        min="0"
                        max="9999"
                        value="{{ old('sort_order', $project->sort_order ?? 0) }}"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm tabular-nums text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    <p class="mt-1 text-xs text-ink-muted">
                        Lower numbers appear first on the portfolio list.
                    </p>
                    @error('sort_order')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-surface-subtle p-3.5 transition hover:border-line-strong">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        @checked(old('is_featured', $project->is_featured))
                        class="mt-0.5 h-4 w-4 rounded border-line-strong accent-primary focus:ring-primary/20"
                    >
                    <span>
                        <span class="block text-sm font-medium text-ink">
                            Feature on Landing Page
                        </span>
                        <span class="mt-0.5 block text-xs text-ink-muted">
                            Pin this project to the Selected Work section on loftide.com.
                        </span>
                    </span>
                </label>

                @if ($isEditing && $project->published_at)
                    <div class="rounded-lg border border-line bg-surface-subtle px-3.5 py-2.5 font-mono text-xs text-ink-muted">
                        Published: <span class="text-ink">{{ $project->published_at->format('Y-m-d H:i') }}</span>
                    </div>
                @endif
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-2.5">
                    <a
                        href="{{ route('projects.index') }}"
                        class="rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        {{ $isEditing ? 'Update Project' : 'Create Project' }}
                    </button>
                </div>
            </x-slot:footer>
        </x-dashboard.panel>

        <x-dashboard.panel
            title="Cover Image"
            subtitle="16:10 landscape · JPG, PNG, or WebP up to 4 MB."
        >
            <div class="space-y-3.5">
                <div class="relative aspect-[16/10] w-full overflow-hidden rounded-xl border border-dashed border-line-strong bg-surface-subtle">
                    <img
                        data-cover-preview
                        src="{{ $coverUrl ?? '' }}"
                        alt="Project cover preview"
                        class="h-full w-full object-cover {{ $coverUrl ? '' : 'hidden' }}"
                    >
                    <div
                        data-cover-placeholder
                        class="flex h-full flex-col items-center justify-center px-4 text-center {{ $coverUrl ? 'hidden' : '' }}"
                    >
                        <svg class="h-6 w-6 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <circle cx="8.5" cy="10.5" r="1.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 16-5-5-4 4-2-2-5 5" />
                        </svg>
                        <span class="mt-2 font-mono text-xs text-ink-muted">No cover image selected</span>
                    </div>
                </div>

                <div>
                    <input
                        id="cover_image"
                        name="cover_image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        data-cover-input
                        class="block w-full cursor-pointer rounded-lg border border-line bg-surface px-3 py-2 text-xs text-ink-muted file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-primary-soft file:px-2.5 file:py-1 file:font-mono file:text-xs file:font-medium file:text-primary-800 hover:file:bg-primary-100"
                    >
                    @error('cover_image')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                @if ($isEditing && $coverUrl)
                    <label class="flex cursor-pointer items-center gap-2 text-xs text-danger">
                        <input
                            type="checkbox"
                            name="remove_cover_image"
                            value="1"
                            @checked(old('remove_cover_image'))
                            class="h-3.5 w-3.5 rounded border-danger/40 accent-danger"
                        >
                        <span>Remove existing cover image on save</span>
                    </label>
                @endif
            </div>
        </x-dashboard.panel>
    </div>
</div>
