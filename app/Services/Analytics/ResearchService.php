<?php

namespace App\Services\Analytics;

use App\Enums\AttemptStatus;
use App\Enums\QuizPurpose;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Pre-test / post-test comparison for the thesis research. Only the FIRST completed attempt
 * of each employee counts, so repeated attempts do not distort the measured improvement.
 * Employees are identified by their pseudonymous research code, never by name.
 */
class ResearchService
{
    /**
     * Pre-tests with a paired post-test that the user manages.
     *
     * @return Collection<int, Quiz>
     */
    public function pairs(User $user): Collection
    {
        return Quiz::manageableBy($user)
            ->where('purpose', QuizPurpose::PreTest)
            ->whereNotNull('paired_quiz_id')
            ->whereHas('pairedQuiz', fn ($query) => $query->where('purpose', QuizPurpose::PostTest))
            ->with(['pairedQuiz', 'course:id,title'])
            ->orderBy('title')
            ->get();
    }

    /**
     * @return array{
     *     employees: Collection<int, object>,
     *     stats: array<string, float|int|null>,
     *     topics: Collection<int, object>,
     *     groups: Collection<int, object>
     * }
     */
    public function comparison(Quiz $pre, Quiz $post, ?int $departmentId = null): array
    {
        $preAttempts = $this->firstAttempts($pre, $departmentId);
        $postAttempts = $this->firstAttempts($post, $departmentId);
        $groups = $this->groupLabels($preAttempts->keys()->merge($postAttempts->keys())->unique()->all());

        $employees = $preAttempts->keys()
            ->intersect($postAttempts->keys())
            ->map(fn (int $userId): object => (object) [
                'user_id' => $userId,
                'code' => $groups[$userId]->code ?? '',
                'group' => $groups[$userId]->department ?? '—',
                'pre' => (float) $preAttempts[$userId]->percentage,
                'post' => (float) $postAttempts[$userId]->percentage,
                'delta' => round((float) $postAttempts[$userId]->percentage - (float) $preAttempts[$userId]->percentage, 2),
            ])
            ->sortBy('code')
            ->values();

        return [
            'employees' => $employees,
            'stats' => $this->statistics($employees, $preAttempts->count(), $postAttempts->count()),
            'topics' => $this->topicComparison($preAttempts->pluck('id')->all(), $postAttempts->pluck('id')->all()),
            'groups' => $employees->groupBy('group')->map(fn (Collection $rows, string $group): object => (object) [
                'group' => $group,
                'n' => $rows->count(),
                'pre' => round($rows->avg('pre'), 1),
                'post' => round($rows->avg('post'), 1),
                'delta' => round($rows->avg('delta'), 1),
            ])->sortKeys()->values(),
        ];
    }

    /**
     * One row per answer of the first pre/post attempts - long format for R / SPSS / Python.
     *
     * @return \Generator<int, list<scalar|null>>
     */
    public function exportRows(Quiz $pre, Quiz $post, ?int $departmentId = null): \Generator
    {
        $attempts = $this->firstAttempts($pre, $departmentId)->merge($this->firstAttempts($post, $departmentId))->values();
        $groups = $this->groupLabels($attempts->pluck('user_id')->unique()->all());
        $topics = DB::table('question_topic')
            ->join('topics', 'topics.id', '=', 'question_topic.topic_id')
            ->get(['question_topic.question_id', 'topics.slug'])
            ->groupBy('question_id')
            ->map(fn (Collection $rows): string => $rows->pluck('slug')->implode('|'));

        foreach ($attempts->chunk(200) as $chunk) {
            $answers = DB::table('quiz_answers')->whereIn('quiz_attempt_id', $chunk->pluck('id'))->get()->groupBy('quiz_attempt_id');

            foreach ($chunk as $attempt) {
                $group = $groups[$attempt->user_id] ?? null;

                foreach ($answers[$attempt->id] ?? [] as $answer) {
                    yield [
                        $group?->code,
                        $group?->department,
                        $attempt->quiz_id === $pre->id ? 'pre' : 'post',
                        $attempt->quiz_id,
                        $attempt->finished_at?->toDateString(),
                        $attempt->time_spent_seconds,
                        (float) $attempt->percentage,
                        $answer->question_id,
                        json_decode($answer->question_snapshot, true)['type'] ?? null,
                        $topics[$answer->question_id] ?? '',
                        $answer->response === null ? 0 : 1,
                        (int) $answer->is_correct,
                        (float) $answer->points_awarded,
                        (float) $answer->max_points,
                    ];
                }
            }
        }
    }

    /**
     * @return list<string>
     */
    public static function exportHeader(): array
    {
        return [
            'research_code', 'department', 'phase', 'quiz_id', 'finished_on',
            'attempt_seconds', 'attempt_percentage', 'question_id', 'question_type', 'topics', 'answered',
            'is_correct', 'points', 'max_points',
        ];
    }

    /**
     * First completed attempt per employee.
     *
     * @return Collection<int, QuizAttempt> keyed by user ID
     */
    private function firstAttempts(Quiz $quiz, ?int $departmentId): Collection
    {
        return QuizAttempt::where('quiz_id', $quiz->id)
            ->where('status', AttemptStatus::Completed)
            ->when($departmentId, fn ($query, int $id) => $query->whereIn(
                'user_id',
                DB::table('department_user')->where('department_id', $id)->where('role', 'employee')->select('user_id'),
            ))
            ->orderBy('attempt_number')
            ->get()
            ->unique('user_id')
            ->keyBy('user_id');
    }

    /**
     * Pseudonym and grouping variables per employee (first department).
     *
     * @param  list<int>  $userIds
     * @return Collection<int, object{code: string, department: string|null}>
     */
    private function groupLabels(array $userIds): Collection
    {
        if ($userIds === []) {
            return collect();
        }

        $departments = DB::table('department_user')
            ->join('departments', 'departments.id', '=', 'department_user.department_id')
            ->whereIn('department_user.user_id', $userIds)
            ->where('department_user.role', 'employee')
            ->orderBy('departments.id')
            ->get(['department_user.user_id', 'departments.name'])
            ->unique('user_id')
            ->keyBy('user_id');

        return DB::table('users')
            ->whereIn('users.id', $userIds)
            ->get(['users.id', 'users.research_code'])
            ->mapWithKeys(fn (object $row): array => [(int) $row->id => (object) [
                'code' => $row->research_code,
                'department' => $departments[$row->id]->name ?? null,
            ]]);
    }

    /**
     * Descriptive statistics and a paired t-test of the improvement.
     *
     * @param  Collection<int, object>  $employees
     * @return array<string, float|int|null>
     */
    private function statistics(Collection $employees, int $preCount, int $postCount): array
    {
        $n = $employees->count();
        $deltas = $employees->pluck('delta');
        $meanDelta = $n > 0 ? $deltas->avg() : null;
        $sd = $n > 1 ? sqrt($deltas->sum(fn (float $d): float => ($d - $meanDelta) ** 2) / ($n - 1)) : null;

        return [
            'pre_participants' => $preCount,
            'post_participants' => $postCount,
            'paired' => $n,
            'mean_pre' => $n > 0 ? round($employees->avg('pre'), 2) : null,
            'mean_post' => $n > 0 ? round($employees->avg('post'), 2) : null,
            'mean_delta' => $meanDelta !== null ? round($meanDelta, 2) : null,
            'sd_delta' => $sd !== null ? round($sd, 2) : null,
            'improved' => $employees->where('delta', '>', 0)->count(),
            // Paired t statistic (df = n - 1) and Cohen's d for paired samples.
            't' => $sd ? round($meanDelta / ($sd / sqrt($n)), 3) : null,
            'df' => $n > 1 ? $n - 1 : null,
            'cohens_d' => $sd ? round($meanDelta / $sd, 3) : null,
        ];
    }

    /**
     * @param  list<int>  $preAttemptIds
     * @param  list<int>  $postAttemptIds
     * @return Collection<int, object{topic: string, pre: float|null, post: float|null, delta: float|null}>
     */
    private function topicComparison(array $preAttemptIds, array $postAttemptIds): Collection
    {
        $rates = fn (array $attemptIds): Collection => DB::table('quiz_answers')
            ->join('question_topic', 'question_topic.question_id', '=', 'quiz_answers.question_id')
            ->join('topics', 'topics.id', '=', 'question_topic.topic_id')
            ->whereIn('quiz_answers.quiz_attempt_id', $attemptIds ?: [0])
            ->groupBy('topics.name')
            ->select('topics.name')
            ->selectRaw('100.0 * SUM(quiz_answers.points_awarded) / NULLIF(SUM(quiz_answers.max_points), 0) AS success')
            ->pluck('success', 'name');

        $pre = $rates($preAttemptIds);
        $post = $rates($postAttemptIds);

        return $pre->keys()->merge($post->keys())->unique()->sort()->values()
            ->map(fn (string $topic): object => (object) [
                'topic' => $topic,
                'pre' => isset($pre[$topic]) ? round((float) $pre[$topic], 1) : null,
                'post' => isset($post[$topic]) ? round((float) $post[$topic], 1) : null,
                'delta' => isset($pre[$topic], $post[$topic]) ? round((float) $post[$topic] - (float) $pre[$topic], 1) : null,
            ])
            ->sortBy('pre')
            ->values();
    }
}
