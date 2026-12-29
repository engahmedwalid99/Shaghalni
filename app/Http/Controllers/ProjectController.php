<?php

namespace App\Http\Controllers;

use App\Enums\ExperienceLevel;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\Skill;
use App\Services\CacheInvalidator;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $skillSlug = trim((string) $request->query('skill', ''));
        $experience = trim((string) $request->query('experience', ''));
        $budgetMin = $request->query('budget_min');
        $budgetMax = $request->query('budget_max');
        $sort = (string) $request->query('sort', 'latest');

        $query = Project::query()
            ->select([
                'id', 'client_id', 'title', 'slug', 'description',
                'budget_min_cents', 'budget_max_cents', 'duration_days',
                'experience_level', 'status', 'proposals_count', 'published_at', 'created_at',
            ])
            ->where('status', ProjectStatus::Open)
            ->with([
                'client:id,name,avatar_path,is_verified,client_rating_avg_x100,client_rating_count',
                'skills:id,name,slug',
            ]);

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $like = '%'.$q.'%';
                $sub->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        if ($skillSlug !== '') {
            $query->whereHas('skills', fn ($sub) => $sub->where('slug', $skillSlug));
        }

        if ($experience !== '' && ExperienceLevel::tryFrom($experience) !== null) {
            $query->where('experience_level', $experience);
        }

        if (is_numeric($budgetMin) && (float) $budgetMin > 0) {
            $query->where('budget_max_cents', '>=', (int) round(((float) $budgetMin) * 100));
        }

        if (is_numeric($budgetMax) && (float) $budgetMax > 0) {
            $query->where('budget_min_cents', '<=', (int) round(((float) $budgetMax) * 100));
        }

        match ($sort) {
            'budget_high' => $query->orderByDesc('budget_max_cents')->orderByDesc('id'),
            'budget_low' => $query->orderBy('budget_min_cents')->orderByDesc('id'),
            'fewest_proposals' => $query->orderBy('proposals_count')->orderByDesc('id'),
            default => $query->orderByDesc('published_at')->orderByDesc('id'),
        };

        $projects = $query->cursorPaginate(12)->withQueryString();

        $skills = Cache::remember(CacheInvalidator::SKILLS_CACHE_KEY, 600, function (): array {
            return Skill::query()
                ->select(['id', 'name', 'slug', 'group'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
                ->map(fn (Skill $s): array => ['id' => $s->id, 'name' => $s->name, 'slug' => $s->slug, 'group' => $s->group])
                ->all();
        });

        return view('projects.index', compact('projects', 'skills', 'q', 'skillSlug', 'experience', 'budgetMin', 'budgetMax', 'sort'));
    }

    public function show(Request $request, Project $project, SettingsService $settings): View
    {
        Gate::authorize('view', $project);

        $project->load([
            'client:id,name,username,avatar_path,is_verified,completed_deals_count,client_rating_avg_x100,client_rating_count,created_at',
            'skills:id,name,slug',
        ]);

        $user = $request->user();
        $isOwner = $user !== null && $user->id === $project->client_id;
        $proposals = collect();
        $myProposal = null;

        if ($isOwner || ($user !== null && $user->hasAdminPermission('review_projects'))) {
            $proposals = $project->proposals()
                ->with(['freelancer:id,name,title,avatar_path,is_verified,is_top_rated,rating_avg_x100,rating_count,completed_deals_count'])
                ->latest('id')
                ->get();
        } elseif ($user !== null) {
            $myProposal = $project->proposals()
                ->where('freelancer_id', $user->id)
                ->first();
        }

        return view('projects.show', [
            'project' => $project,
            'proposals' => $proposals,
            'myProposal' => $myProposal,
            'isOwner' => $isOwner,
            'commissionRateBps' => $settings->commissionRateBps(),
            'egpRatePiasters' => $settings->egpRatePiasters(),
        ]);
    }
}
