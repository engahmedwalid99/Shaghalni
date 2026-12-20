<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;

/** تصفّح المشاريع المنشورة (متاح للزوار) */
class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::approved()
            ->with(['client:id,name', 'category'])
            ->withCount('proposals')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('description', 'like', $term));
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when(
                $request->query('sort') === 'budget',
                fn ($query) => $query->orderByDesc('budget_max'),
                fn ($query) => $query->latest('approved_at')
            )
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('projects.index', compact('projects', 'categories'));
    }

    public function show(Request $request, Project $project)
    {
        $user = $request->user();

        // المشروع المنشور متاح للكل. غير كده: صاحبه، المستقل المعيّن عليه، أو الأدمن.
        $canView = $project->status === Project::APPROVED
            || ($user && ($user->isAdmin() || $project->client_id === $user->id || $project->freelancer_id === $user->id));

        abort_unless($canView, 404);

        $project->load(['client', 'category', 'freelancer'])->loadCount('proposals');

        $myProposal = $user?->isFreelancer()
            ? $project->proposals()->where('freelancer_id', $user->id)->first()
            : null;

        return view('projects.show', compact('project', 'myProposal'));
    }
}
