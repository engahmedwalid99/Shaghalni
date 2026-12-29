<?php

namespace App\Http\Controllers;

use App\Actions\Wallet\EnsureWalletAction;
use App\Enums\DealStatus;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Deal;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use App\Services\CacheInvalidator;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, SettingsService $settings, EnsureWalletAction $wallets): Response|View|RedirectResponse
    {
        if ($request->user() !== null) {
            return app(DashboardController::class)($request, $wallets);
        }

        $ttl = (int) config('shagalni.performance.public_cache_ttl_seconds', 120);

        $data = Cache::remember(CacheInvalidator::HOME_CACHE_KEY, $ttl, function (): array {
            $projects = Project::query()
                ->select([
                    'id', 'client_id', 'title', 'slug', 'description',
                    'budget_min_cents', 'budget_max_cents', 'duration_days',
                    'experience_level', 'proposals_count', 'published_at', 'status',
                ])
                ->where('status', ProjectStatus::Open)
                ->with([
                    'client:id,name,avatar_path,is_verified,client_rating_avg_x100',
                    'skills:id,name,slug',
                ])
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(6)
                ->get()
                ->map(fn (Project $p): array => [
                    'id' => $p->id,
                    'title' => $p->title,
                    'excerpt' => mb_substr($p->description, 0, 140),
                    'budget' => $p->formattedBudgetRange(),
                    'duration_days' => $p->duration_days,
                    'experience_level' => $p->experience_level->label(),
                    'proposals_count' => $p->proposals_count,
                    'published_human' => $p->published_at?->diffForHumans() ?? '',
                    'client_name' => $p->client->name,
                    'client_avatar' => $p->client->avatarUrl(),
                    'client_initials' => $p->client->initials(),
                    'client_verified' => $p->client->is_verified,
                    'skills' => $p->skills->map(fn (Skill $s): array => ['name' => $s->name, 'slug' => $s->slug])->all(),
                    'url' => route('projects.show', $p),
                ])
                ->all();

            $skills = Skill::query()
                ->select(['id', 'name', 'slug'])
                ->where('is_active', true)
                ->orderBy('name')
                ->limit(12)
                ->get()
                ->map(fn (Skill $s): array => ['name' => $s->name, 'slug' => $s->slug])
                ->all();

            $stats = [
                'open_projects' => Project::query()->where('status', ProjectStatus::Open)->count(),
                'freelancers' => User::query()->where('role', UserRole::Freelancer)->where('is_active', true)->count(),
                'completed_deals' => Deal::query()->where('status', DealStatus::Completed)->count(),
            ];

            return compact('projects', 'skills', 'stats');
        });

        $commissionPercent = number_format($settings->commissionRateBps() / 100, $settings->commissionRateBps() % 100 === 0 ? 0 : 2);

        $html = view('home', [
            'projects' => $data['projects'],
            'skills' => $data['skills'],
            'stats' => $data['stats'],
            'commissionPercent' => $commissionPercent,
        ])->render();

        $etag = '"'.sha1($html).'"';
        $response = response($html, 200)
            ->header('Cache-Control', 'public, max-age=60, stale-while-revalidate=120')
            ->header('ETag', $etag);

        if (request()->header('If-None-Match') === $etag) {
            $response->setStatusCode(304)->setContent('');
        }

        return $response;
    }
}
