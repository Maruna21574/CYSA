<?php

namespace App\Services\Demo;

use App\Enums\DepartmentRole;
use App\Enums\QuizPurpose;
use App\Enums\UserRole;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Department;
use App\Models\Organization;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\Library\CourseLibrary;
use App\Services\Progress\ProgressService;
use App\Services\Quiz\AttemptService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * The sample company behind the public demo. It has one shared, read-only administrator and
 * a short-lived employee account for every visitor, so visitors never see each other's progress.
 */
class DemoWorkspace
{
    /** A domain that can never receive e-mail (RFC 2606). */
    public const EMAIL_DOMAIN = 'ukazka.invalid';

    private const VISITOR_HOURS = 4;

    private const MAX_VISITORS = 60;

    private const DEPARTMENTS = ['Účtovníctvo', 'Obchod', 'Výroba'];

    /** First name, last name, department index, chance of a correct answer, finished courses. */
    private const COLLEAGUES = [
        ['Martin', 'Horváth', 0, 0.95, 4],
        ['Zuzana', 'Kováčová', 0, 0.85, 3],
        ['Peter', 'Varga', 0, 0.60, 1],
        ['Lucia', 'Tóthová', 0, 0.90, 5],
        ['Michal', 'Nagy', 1, 0.75, 2],
        ['Katarína', 'Balážová', 1, 0.80, 3],
        ['Tomáš', 'Molnár', 1, 0.45, 0],
        ['Eva', 'Szabová', 1, 0.90, 4],
        ['Juraj', 'Krajčí', 2, 0.55, 1],
        ['Monika', 'Poláková', 2, 0.70, 2],
        ['Andrej', 'Šimko', 2, 0.35, 0],
        ['Jana', 'Urbanová', 2, 0.85, 3],
    ];

    public function __construct(
        private CourseLibrary $library,
        private ProgressService $progress,
        private AttemptService $attempts,
    ) {}

    public function organization(): ?Organization
    {
        return Organization::where('is_demo', true)->first();
    }

    public function admin(): User
    {
        return User::where('organization_id', $this->ensure()->id)
            ->where('role', UserRole::OrganizationAdmin)
            ->firstOrFail();
    }

    /**
     * The sample company, created on first use.
     */
    public function ensure(): Organization
    {
        return $this->organization() ?? Cache::lock('demo-setup', 120)->block(60, fn (): Organization => $this->organization()
            ?? DB::transaction(fn (): Organization => $this->build()));
    }

    /**
     * A fresh employee account with a bit of history, so that no screen is empty.
     */
    public function createVisitor(): User
    {
        $organization = $this->ensure();
        $this->prune(keep: self::MAX_VISITORS - 1);

        return DB::transaction(function () use ($organization): User {
            $visitor = $this->createUser($organization, UserRole::Employee, 'Adam', 'Novák', 'navstevnik-'.Str::lower(Str::random(12)));
            $department = Department::where('organization_id', $organization->id)->orderBy('id')->firstOrFail();
            $department->members()->attach($visitor->id, ['role' => DepartmentRole::Employee->value]);

            $courses = $this->courses($organization);
            $this->study($visitor, $courses->first(), 0.55, lessons: 2);

            if ($second = $courses->get(1)) {
                $this->study($visitor, $second, 1.0);
            }

            return $visitor;
        });
    }

    /**
     * Removes visitor accounts that are old or above the limit, together with everything they did.
     *
     * @return int number of accounts removed
     */
    public function prune(int $keep = self::MAX_VISITORS): int
    {
        $organization = $this->organization();

        if (! $organization) {
            return 0;
        }

        $visitors = User::withTrashed()
            ->where('organization_id', $organization->id)
            ->where('email', 'like', 'navstevnik-%@'.self::EMAIL_DOMAIN)
            ->latest('id')
            ->get(['id', 'created_at']);

        $expired = $visitors
            ->filter(fn (User $user, int $index): bool => $index >= $keep || $user->created_at->lessThan(now()->subHours(self::VISITOR_HOURS)))
            ->pluck('id');

        if ($expired->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($expired): void {
            Certificate::whereIn('user_id', $expired)->delete();
            QuizAttempt::whereIn('user_id', $expired)->delete();
            DB::table('notifications')->where('notifiable_type', (new User)->getMorphClass())->whereIn('notifiable_id', $expired)->delete();
            DB::table('sessions')->whereIn('user_id', $expired)->delete();
            User::withTrashed()->whereIn('id', $expired)->forceDelete();
        });

        return $expired->count();
    }

    private function build(): Organization
    {
        $organization = new Organization;
        $organization->forceFill([
            'name' => 'Vzorová firma s.r.o.',
            'slug' => 'vzorova-firma-ukazka',
            'city' => 'Bratislava',
            'is_demo' => true,
        ])->save();

        $admin = $this->createUser($organization, UserRole::OrganizationAdmin, 'Mária', 'Vzorová', 'admin');
        $departments = [];

        foreach (self::DEPARTMENTS as $name) {
            $department = new Department(['name' => $name]);
            $department->organization_id = $organization->id;
            $department->save();
            $departments[] = $department;
        }

        $trainer = $this->createUser($organization, UserRole::Trainer, 'Pavol', 'Hudec', 'skolitel');

        foreach ($departments as $department) {
            $department->members()->attach($trainer->id, ['role' => DepartmentRole::Trainer->value]);
        }

        $this->library->install($organization, $admin);
        $courses = $this->courses($organization);

        foreach ($courses as $course) {
            foreach ($departments as $department) {
                $course->assignments()->create(['department_id' => $department->id, 'assigned_by' => $admin->id]);
            }
        }

        mt_srand(2026);

        foreach (self::COLLEAGUES as $index => [$firstName, $lastName, $department, $skill, $finished]) {
            $employee = $this->createUser($organization, UserRole::Employee, $firstName, $lastName, 'zamestnanec'.($index + 1));
            $departments[$department]->members()->attach($employee->id, ['role' => DepartmentRole::Employee->value]);
            $employee->forceFill(['last_login_at' => now()->subDays($index)])->save();

            try {
                Carbon::setTestNow(now()->subDays(30 - $index));

                foreach ($courses->take($finished) as $course) {
                    $this->study($employee, $course, $skill);
                }

                if ($next = $courses->get($finished)) {
                    $this->study($employee, $next, $skill, lessons: 1 + $index % 3);
                }
            } finally {
                Carbon::setTestNow();
            }
        }

        return $organization;
    }

    /**
     * The entry/exit programme first, then the other library courses.
     *
     * @return Collection<int, Course>
     */
    private function courses(Organization $organization): Collection
    {
        return Course::where('organization_id', $organization->id)->orderBy('id')->get();
    }

    /**
     * Reads the lessons of a course (all of them, or only the first few) and writes its tests.
     */
    private function study(User $user, Course $course, float $skill, ?int $lessons = null): void
    {
        $quizzes = Quiz::where('course_id', $course->id)->with('course')->get();
        $entry = $quizzes->firstWhere('purpose', QuizPurpose::PreTest);

        if ($entry) {
            $this->write($entry, $user, $skill * 0.6);
        }

        foreach ($course->orderedChapters(publishedOnly: true)->take($lessons ?? PHP_INT_MAX) as $chapter) {
            $this->progress->markStarted($user, $chapter);
            $this->progress->markCompleted($user, $chapter);
        }

        if ($lessons === null) {
            foreach ($quizzes->where('purpose', '!=', QuizPurpose::PreTest) as $quiz) {
                $this->write($quiz, $user, $skill);
            }
        }
    }

    private function write(Quiz $quiz, User $user, float $skill): void
    {
        $attempt = $this->attempts->start($quiz, $user);

        foreach ($attempt->answers as $answer) {
            $this->attempts->saveAnswer($attempt, $answer->question_id, $this->response($answer, mt_rand(1, 100) <= (int) round($skill * 100)));
        }

        $attempt = $this->attempts->submit($attempt);

        // Generated in an instant; a believable duration keeps the statistics meaningful.
        $seconds = mt_rand(150, 540);
        $attempt->forceFill(['started_at' => $attempt->finished_at->copy()->subSeconds($seconds), 'time_spent_seconds' => $seconds])->save();
    }

    /**
     * Library tests use choice questions only.
     *
     * @return array{selected: list<int>}
     */
    private function response(QuizAnswer $answer, bool $correct): array
    {
        $options = collect($answer->question_snapshot['options']);
        $picked = $options->where('is_correct', $correct);

        return ['selected' => ($correct ? $picked : $picked->take(1))->pluck('id')->values()->all()];
    }

    private function createUser(Organization $organization, UserRole $role, string $firstName, string $lastName, string $login): User
    {
        $user = new User;
        $user->forceFill([
            'organization_id' => $organization->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $login.'@'.self::EMAIL_DOMAIN,
            'password' => Str::random(40),
            'role' => $role,
            'is_active' => true,
            'email_notifications' => false,
            'email_verified_at' => now(),
        ])->save();

        return $user->setRelation('organization', $organization);
    }
}
