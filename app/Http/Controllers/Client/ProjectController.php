<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = $request->user()->projects()
            ->with('category')->withCount('proposals')
            ->latest()->paginate(10);

        return view('client.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('client.projects.create', [
            'project' => new Project,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = $request->user()->projects()->create($request->validated()); // status = pending

        return redirect()->route('client.projects.show', $project)
            ->with('success', 'وصل مشروعك. هيتراجع من الإدارة وبعدها يتنشر للمستقلين.');
    }

    public function show(Project $project)
    {
        $this->own($project);
        $project->load(['category', 'freelancer', 'proposals.freelancer']);

        return view('client.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->own($project);
        abort_unless($project->isEditable(), 403, 'مينفعش تعدّل المشروع بعد نشره.');

        return view('client.projects.edit', [
            'project' => $project,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->own($project);
        abort_unless($project->isEditable(), 403);

        $project->update($request->validated());
        // أي تعديل بعد الرفض = إعادة إرسال للمراجعة
        $project->forceFill(['status' => Project::PENDING, 'rejection_reason' => null])->save();

        return redirect()->route('client.projects.show', $project)
            ->with('success', 'اتحفظ التعديل واتبعت للمراجعة.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->own($project);
        abort_if(in_array($project->status, [Project::IN_PROGRESS, Project::COMPLETED], true), 403);

        $project->delete();

        return redirect()->route('client.projects.index')->with('success', 'اتمسح المشروع.');
    }

    /** العميل يقفل المشروع بعد استلام الشغل */
    public function complete(Project $project): RedirectResponse
    {
        $this->own($project);
        abort_unless($project->status === Project::IN_PROGRESS, 403);

        $project->forceFill(['status' => Project::COMPLETED, 'completed_at' => now()])->save();

        return back()->with('success', 'اتقفل المشروع كمكتمل.');
    }

    private function own(Project $project): void
    {
        abort_unless($project->client_id === auth()->id(), 403);
    }
}
