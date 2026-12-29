<?php

namespace App\Http\Controllers\Client;

use App\Actions\Projects\SaveProjectAction;
use App\Enums\ExperienceLevel;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\Skill;
use App\Services\AuditLogger;
use App\Services\CacheInvalidator;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));

        $projects = $request->user()->projects()
            ->select(['id', 'client_id', 'title', 'status', 'budget_min_cents', 'budget_max_cents', 'proposals_count', 'created_at', 'rejection_reason'])
            ->with('deal.conversation:id,deal_id')
            ->when($status !== '' && ProjectStatus::tryFrom($status) !== null, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->cursorPaginate(15)
            ->withQueryString();

        return view('client.projects.index', compact('projects', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('create', Project::class);

        $skills = Skill::query()->where('is_active', true)->orderBy('group')->orderBy('name')->get();
        $levels = ExperienceLevel::cases();

        return view('client.projects.create', compact('skills', 'levels'));
    }

    public function store(ProjectRequest $request, SaveProjectAction $action): RedirectResponse
    {
        Gate::authorize('create', Project::class);

        $project = $action->create($request->user(), $request->validated());

        return redirect()->route('client.projects.show', $project)
            ->with('status', 'تم إرسال مشروعك للمراجعة، وسيصلك إشعار فور قبوله ونشره.');
    }

    public function show(Request $request, Project $project, SettingsService $settings): View
    {
        Gate::authorize('manageProposals', $project);

        $project->load([
            'skills:id,name,slug',
            'deal.conversation:id,deal_id',
            'proposals' => fn ($q) => $q
                ->with(['freelancer:id,name,title,avatar_path,is_verified,is_top_rated,rating_avg_x100,rating_count,completed_deals_count'])
                ->latest('id'),
        ]);

        return view('client.projects.show', [
            'project' => $project,
            'egpRatePiasters' => $settings->egpRatePiasters(),
            'walletAvailableCents' => (int) ($request->user()->wallet?->available_cents ?? 0),
        ]);
    }

    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        $project->load('skills:id');
        $skills = Skill::query()->where('is_active', true)->orderBy('group')->orderBy('name')->get();
        $levels = ExperienceLevel::cases();

        return view('client.projects.edit', compact('project', 'skills', 'levels'));
    }

    public function update(ProjectRequest $request, Project $project, SaveProjectAction $action): RedirectResponse
    {
        Gate::authorize('update', $project);

        $action->update($project, $request->user(), $request->validated());

        return redirect()->route('client.projects.show', $project)
            ->with('status', 'تم تحديث بيانات المشروع بنجاح.');
    }

    public function toggleStatus(
        Request $request,
        Project $project,
        AuditLogger $audit,
        CacheInvalidator $cache,
    ): RedirectResponse {
        Gate::authorize('toggleStatus', $project);

        $target = (string) $request->input('status');

        if (! in_array($target, [ProjectStatus::Open->value, ProjectStatus::Cancelled->value], true)) {
            abort(422, 'حالة غير مسموحة.');
        }

        if ($target === ProjectStatus::Open->value && $project->status !== ProjectStatus::Cancelled) {
            return back()->withErrors(['status' => 'يمكن إعادة فتح المشاريع الملغاة بعد مراجعة الإدارة أو إن كانت منشورة مسبقًا.']);
        }

        $nextStatus = $target === ProjectStatus::Open->value && $project->published_at === null
            ? ProjectStatus::PendingReview
            : ProjectStatus::from($target);

        $project->update(['status' => $nextStatus]);
        $audit->log('project.status_toggled', $request->user(), $project, ['status' => $nextStatus->value]);
        $cache->invalidateProjects();

        return back()->with('status', 'تم تحديث حالة المشروع إلى: '.$nextStatus->label());
    }
}
