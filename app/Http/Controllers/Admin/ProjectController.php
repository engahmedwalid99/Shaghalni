<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Projects\ReviewProjectAction;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', ProjectStatus::PendingReview->value);

        $projects = Project::query()
            ->with(['client:id,name,email,is_verified', 'skills:id,name'])
            ->when($status !== 'all' && ProjectStatus::tryFrom($status) !== null, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->cursorPaginate(20)
            ->withQueryString();

        return view('admin.projects.index', compact('projects', 'status'));
    }

    public function show(Project $project): View
    {
        $project->load(['client:id,name,email,is_verified,completed_deals_count', 'skills:id,name', 'reviewer:id,name']);

        return view('admin.projects.show', compact('project'));
    }

    public function approve(Request $request, Project $project, ReviewProjectAction $action): RedirectResponse
    {
        $action->approve($project, $request->user());

        return back()->with('status', 'تمت الموافقة على المشروع ونشره بنجاح.');
    }

    public function reject(Request $request, Project $project, ReviewProjectAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'reason.required' => 'يرجى كتابة سبب الرفض.',
        ]);

        $action->reject($project, $request->user(), (string) $validated['reason']);

        return back()->with('status', 'تم رفض المشروع وإرسال إشعار للعميل بالسبب.');
    }
}
