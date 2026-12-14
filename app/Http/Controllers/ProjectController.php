<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Http\Requests\Projects\StoreProjectRequest;
use App\Http\Requests\Projects\UpdateProjectRequest;
use App\Models\Project;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of portfolio projects.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));
        $validStatus = ProjectStatus::tryFrom($statusFilter);

        $projects = Project::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('client_name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($validStatus !== null, function ($query) use ($validStatus): void {
                $query->where('status', $validStatus);
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Project::query()->count(),
            'published' => Project::query()->where('status', ProjectStatus::Published)->count(),
            'draft' => Project::query()->where('status', ProjectStatus::Draft)->count(),
            'archived' => Project::query()->where('status', ProjectStatus::Archived)->count(),
            'featured' => Project::query()->featured()->count(),
        ];

        return view('projects.index', [
            'projects' => $projects,
            'counts' => $counts,
            'search' => $search,
            'activeStatus' => $validStatus?->value ?? 'all',
        ]);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        return view('projects.create', [
            'project' => new Project([
                'status' => ProjectStatus::Draft,
                'sort_order' => (int) Project::query()->max('sort_order') + 1,
            ]),
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cover_image']);
        $status = ProjectStatus::from($data['status']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('projects', 'public');
        }

        $data['description'] = HtmlSanitizer::clean($data['description'] ?? null);
        $data['published_at'] = $status === ProjectStatus::Published ? now() : null;

        $project = Project::query()->create($data);

        return redirect()
            ->route('projects.index')
            ->with('status', "Proyek \"{$project->title}\" berhasil dibuat.");
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        return view('projects.edit', [
            'project' => $project,
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    /**
     * Update the specified project in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->safe()->except(['cover_image', 'remove_cover_image']);
        $status = ProjectStatus::from($data['status']);

        if ($request->hasFile('cover_image')) {
            if ($project->cover_image) {
                Storage::disk('public')->delete($project->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')->store('projects', 'public');
        } elseif ($request->boolean('remove_cover_image') && $project->cover_image) {
            Storage::disk('public')->delete($project->cover_image);
            $data['cover_image'] = null;
        }

        $data['description'] = HtmlSanitizer::clean($data['description'] ?? null);

        if ($status === ProjectStatus::Published && $project->published_at === null) {
            $data['published_at'] = now();
        } elseif ($status === ProjectStatus::Draft) {
            $data['published_at'] = null;
        }

        $project->update($data);

        return redirect()
            ->route('projects.index')
            ->with('status', "Proyek \"{$project->title}\" berhasil diperbarui.");
    }

    /**
     * Toggle whether the project is featured on the landing page.
     */
    public function toggleFeatured(Project $project): RedirectResponse
    {
        $project->update([
            'is_featured' => ! $project->is_featured,
        ]);

        $message = $project->is_featured
            ? "Project \"{$project->title}\" marked as featured on landing page."
            : "Project \"{$project->title}\" removed from featured showcase.";

        return back()->with('status', $message);
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;

        if ($project->cover_image) {
            Storage::disk('public')->delete($project->cover_image);
        }

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('status', "Proyek \"{$title}\" dihapus.");
    }
}
