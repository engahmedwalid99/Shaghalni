<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', Project::PENDING);

        $projects = Project::with(['client', 'category'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.projects.index', compact('projects', 'status'));
    }

    public function show(Project $project)
    {
        $project->load(['client', 'category', 'freelancer'])->loadCount('proposals');

        return view('admin.projects.show', compact('project'));
    }

    public function approve(Project $project): RedirectResponse
    {
        abort_unless(in_array($project->status, [Project::PENDING, Project::REJECTED], true), 403);

        $project->forceFill([
            'status' => Project::APPROVED,
            'approved_at' => now(),
            'rejection_reason' => null,
        ])->save();

        return redirect()->route('admin.projects.index')->with('success', 'اتوافق على المشروع واتنشر.');
    }

    public function reject(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->status === Project::PENDING, 403);

        $data = $request->validate(['rejection_reason' => ['required', 'string', 'min:5', 'max:500']]);

        $project->forceFill([
            'status' => Project::REJECTED,
            'rejection_reason' => $data['rejection_reason'],
        ])->save();

        return redirect()->route('admin.projects.index')->with('success', 'اترفض المشروع وسبب الرفض ظاهر للعميل.');
    }
}
