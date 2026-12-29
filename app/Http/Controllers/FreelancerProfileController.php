<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Skill;
use App\Models\User;
use App\Services\CacheInvalidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class FreelancerProfileController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $skillSlug = trim((string) $request->query('skill', ''));
        $verified = $request->boolean('verified');
        $topRated = $request->boolean('top_rated');

        $query = User::query()
            ->select([
                'id', 'name', 'username', 'title', 'nationality', 'avatar_path', 'bio',
                'hourly_rate_cents', 'is_verified', 'is_top_rated', 'skill_verified_at', 'verified_specialty_id',
                'rating_avg_x100', 'rating_count', 'completed_deals_count',
            ])
            ->where('role', UserRole::Freelancer)
            ->where('is_active', true)
            ->with(['skills:id,name,slug', 'verifiedSpecialty:id,name_ar,name_en']);

        if ($q !== '') {
            $like = '%'.$q.'%';
            $query->where(function ($sub) use ($like): void {
                $sub->where('name', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhere('bio', 'like', $like);
            });
        }

        if ($skillSlug !== '') {
            $query->whereHas('skills', fn ($sub) => $sub->where('slug', $skillSlug));
        }

        if ($verified) {
            $query->where('is_verified', true);
        }

        if ($topRated) {
            $query->where('is_top_rated', true);
        }

        $freelancers = $query
            ->orderByDesc('is_top_rated')
            ->orderByDesc('rating_avg_x100')
            ->orderByDesc('completed_deals_count')
            ->orderByDesc('id')
            ->cursorPaginate(12)
            ->withQueryString();

        $skills = Cache::remember(CacheInvalidator::SKILLS_CACHE_KEY, 600, function (): array {
            return Skill::query()
                ->select(['id', 'name', 'slug', 'group'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
                ->map(fn (Skill $s): array => ['id' => $s->id, 'name' => $s->name, 'slug' => $s->slug, 'group' => $s->group])
                ->all();
        });

        return view('freelancers.index', compact('freelancers', 'skills', 'q', 'skillSlug', 'verified', 'topRated'));
    }

    public function showFreelancer(User $user): View
    {
        abort_if(! $user->is_active || $user->isAdmin(), 404);

        $user->load([
            'skills:id,name,slug',
            'verifiedSpecialty:id,name_ar,name_en',
            'receivedReviews' => fn ($q) => $q
                ->where('role_reviewed', 'freelancer')
                ->with('reviewer:id,name,avatar_path,is_verified')
                ->latest('id')
                ->limit(20),
        ]);

        $passedAssessments = $user->assessmentAttempts()
            ->where('passed', true)
            ->with('specialty:id,name_ar,name_en,category_ar')
            ->orderByDesc('score_percent')
            ->orderByDesc('submitted_at')
            ->get()
            ->unique('specialty_id')
            ->values();

        return view('freelancers.show', [
            'freelancer' => $user,
            'passedAssessments' => $passedAssessments,
        ]);
    }

    public function showClient(User $user): View
    {
        abort_if(! $user->is_active || $user->isAdmin(), 404);

        $recentProjects = $user->projects()
            ->select(['id', 'client_id', 'title', 'slug', 'budget_min_cents', 'budget_max_cents', 'status', 'proposals_count', 'published_at'])
            ->whereIn('status', [ProjectStatus::Open, ProjectStatus::InProgress, ProjectStatus::Completed])
            ->latest('published_at')
            ->limit(10)
            ->get();

        $reviews = $user->receivedReviews()
            ->where('role_reviewed', 'client')
            ->with('reviewer:id,name,is_verified')
            ->latest('id')
            ->limit(15)
            ->get();

        $stats = [
            'total_projects' => $user->projects()->whereIn('status', [ProjectStatus::Open, ProjectStatus::InProgress, ProjectStatus::Completed])->count(),
            'completed_deals' => $user->completed_deals_count,
            'open_projects' => $user->projects()->where('status', ProjectStatus::Open)->count(),
        ];

        return view('clients.show', [
            'client' => $user,
            'recentProjects' => $recentProjects,
            'reviews' => $reviews,
            'stats' => $stats,
        ]);
    }
}
