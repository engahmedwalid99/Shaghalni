<?php

namespace App\Http\Controllers;

use App\Models\AssessmentAttempt;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentSpecialty;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    private const PASS_PERCENT = 70;

    private const QUESTIONS_PER_ATTEMPT = 5;

    private const DURATION_SECONDS = 180;

    public function index(Request $request): View
    {
        $user = $request->user()->load('verifiedSpecialty:id,name_ar,name_en');
        $q = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $categories = AssessmentSpecialty::query()
            ->where('is_active', true)
            ->distinct()
            ->orderBy('category_ar')
            ->pluck('category_ar');

        $specialties = AssessmentSpecialty::query()
            ->where('is_active', true)
            ->withCount('questions')
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(fn ($sub) => $sub
                    ->where('name_ar', 'like', $like)
                    ->orWhere('name_en', 'like', $like)
                    ->orWhere('category_ar', 'like', $like));
            })
            ->when($category !== '', fn ($query) => $query->where('category_ar', $category))
            ->orderBy('category_ar')
            ->orderBy('name_ar')
            ->get();

        $recentAttempts = $user->assessmentAttempts()
            ->with('specialty:id,name_ar,name_en')
            ->latest('id')
            ->limit(8)
            ->get();

        $passedSpecialtyIds = $user->assessmentAttempts()
            ->where('passed', true)
            ->pluck('specialty_id')
            ->unique()
            ->all();

        return view('assessments.index', compact(
            'user',
            'specialties',
            'categories',
            'q',
            'category',
            'recentAttempts',
            'passedSpecialtyIds',
        ));
    }

    public function start(Request $request, AssessmentSpecialty $specialty): RedirectResponse
    {
        abort_unless($specialty->is_active, 404);

        $questionIds = $specialty->questions()
            ->inRandomOrder()
            ->limit(self::QUESTIONS_PER_ATTEMPT)
            ->pluck('id')
            ->all();

        if ($questionIds === []) {
            return back()->withErrors(['specialty' => 'لا توجد أسئلة مضافة لهذا التخصص حاليًا.']);
        }

        $attempt = AssessmentAttempt::query()->create([
            'user_id' => $request->user()->id,
            'specialty_id' => $specialty->id,
            'question_ids' => $questionIds,
            'total_count' => count($questionIds),
            'started_at' => now(),
        ]);

        return redirect()->route('assessments.attempts.show', $attempt);
    }

    public function show(Request $request, AssessmentAttempt $attempt): View|RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $attempt->load('specialty');

        if ($attempt->submitted_at !== null) {
            return view('assessments.result', [
                'attempt' => $attempt,
                'passPercent' => self::PASS_PERCENT,
            ]);
        }

        $questionIds = (array) $attempt->question_ids;
        $questions = AssessmentQuestion::query()
            ->whereIn('id', $questionIds)
            ->get()
            ->sortBy(fn (AssessmentQuestion $q) => array_search($q->id, $questionIds, true))
            ->values();

        $elapsed = max(0, (int) $attempt->started_at->diffInSeconds(now(), false));
        $remainingSeconds = max(0, self::DURATION_SECONDS - $elapsed);

        return view('assessments.take', [
            'attempt' => $attempt,
            'questions' => $questions,
            'passPercent' => self::PASS_PERCENT,
            'remainingSeconds' => $remainingSeconds,
            'totalDurationSeconds' => self::DURATION_SECONDS,
        ]);
    }

    public function submit(
        Request $request,
        AssessmentAttempt $attempt,
        AuditLogger $audit,
        Notifier $notifier,
    ): RedirectResponse {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->submitted_at !== null) {
            return redirect()->route('assessments.attempts.show', $attempt);
        }

        $rawAnswers = (array) $request->input('answers', []);
        $questionIds = (array) $attempt->question_ids;

        $questions = AssessmentQuestion::query()
            ->whereIn('id', $questionIds)
            ->get(['id', 'correct_index']);

        $correctCount = 0;
        $cleanAnswers = [];

        foreach ($questions as $question) {
            $chosen = $rawAnswers[$question->id] ?? null;

            if ($chosen !== null && is_numeric($chosen)) {
                $chosenInt = (int) $chosen;
                $cleanAnswers[$question->id] = $chosenInt;

                if ($chosenInt === $question->correct_index) {
                    $correctCount++;
                }
            }
        }

        $total = max(1, $questions->count());
        $scorePercent = (int) round(($correctCount / $total) * 100);
        $passed = $scorePercent >= self::PASS_PERCENT;

        $attempt->update([
            'answers' => $cleanAnswers,
            'correct_count' => $correctCount,
            'total_count' => $questions->count(),
            'score_percent' => $scorePercent,
            'passed' => $passed,
            'submitted_at' => now(),
        ]);

        $user = $request->user();

        if ($passed) {
            $user->forceFill([
                'skill_verified_at' => $user->skill_verified_at ?? now(),
                'verified_specialty_id' => $attempt->specialty_id,
            ])->save();

            $audit->log('assessment.passed', $user, $attempt, [
                'specialty_id' => $attempt->specialty_id,
                'score_percent' => $scorePercent,
            ]);

            $notifier->notify(
                user: $user,
                category: 'kyc',
                title: 'مبروك! اجتزت اختبار التخصص',
                body: "حصلت على {$scorePercent}% في تخصص {$attempt->specialty->name_ar}، وأصبح بإمكانك تقديم العروض على المشاريع الآن.",
                url: route('projects.index'),
                sendEmail: false,
            );
        } else {
            $audit->log('assessment.failed', $user, $attempt, [
                'specialty_id' => $attempt->specialty_id,
                'score_percent' => $scorePercent,
            ]);
        }

        return redirect()->route('assessments.attempts.show', $attempt);
    }
}
