<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Enums\DepartmentRole;
use App\Enums\QuizPurpose;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Department;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\Analytics\AnalyticsFilter;
use App\Services\Analytics\QuizAnalytics;
use App\Services\Analytics\ResearchService;
use App\Services\Quiz\AttemptService;
use App\Support\CsvExport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private User $trainer;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->course = Course::factory()->published()->create();
        $this->trainer = $this->course->author;
        $this->department = Department::factory()->for($this->course->organization)->create(['name' => '4.A']);
        $this->course->assignments()->create(['department_id' => $this->department->id]);
    }

    /**
     * @param  list<Question>  $questions
     */
    private function quiz(array $questions, QuizPurpose $purpose = QuizPurpose::Graded): Quiz
    {
        $quiz = Quiz::factory()->forCourse($this->course)->published()->create(['purpose' => $purpose, 'pass_percentage' => 50]);

        foreach ($questions as $position => $question) {
            $quiz->questions()->attach($question->id, ['position' => $position]);
        }

        return $quiz;
    }

    private function employee(string $lastName = 'Kováč'): User
    {
        $employee = User::factory()->employee()->for($this->course->organization)->create(['last_name' => $lastName]);
        $this->department->members()->attach($employee->id, ['role' => DepartmentRole::Employee->value]);

        return $employee;
    }

    /**
     * @param  list<bool>  $correct  one flag per question, in quiz order
     */
    private function take(Quiz $quiz, User $employee, array $correct): QuizAttempt
    {
        $service = app(AttemptService::class);
        $attempt = $service->start($quiz, $employee);

        foreach ($quiz->questions as $index => $question) {
            $option = $question->options()->where('is_correct', $correct[$index])->first();
            $service->saveAnswer($attempt, $question->id, ['selected' => [$option->id]]);
        }

        return $service->submit($attempt);
    }

    public function test_summary_question_and_wrong_answer_statistics(): void
    {
        $questions = Question::factory()->count(2)->by($this->trainer)->create()->all();
        $quiz = $this->quiz($questions);

        $this->take($quiz, $this->employee(), [true, true]);
        $this->take($quiz, $this->employee(), [true, false]);
        $this->take($quiz, $this->employee(), [false, false]);

        $analytics = app(QuizAnalytics::class);
        $filter = new AnalyticsFilter($this->trainer);

        $summary = $analytics->summary($filter);
        $this->assertSame(3, $summary['employees']);
        $this->assertEqualsWithDelta(50.0, $summary['average'], 0.01);
        $this->assertEqualsWithDelta(66.7, $summary['pass_rate'], 0.1);

        $stats = $analytics->questionStats($filter, 'asc', null)->keyBy('question_id');
        $this->assertEqualsWithDelta(66.7, $stats[$questions[0]->id]->success, 0.1);
        $this->assertEqualsWithDelta(33.3, $stats[$questions[1]->id]->success, 0.1);

        $wrong = $analytics->commonWrongAnswers($filter);
        $this->assertSame(3, $wrong->sum('picks'));

        $employees = $analytics->employeeStats($filter);
        $this->assertTrue($employees->first()->struggling);
    }

    public function test_analytics_never_include_other_trainers_quizzes(): void
    {
        $foreignCourse = Course::factory()->published()->create();
        $foreignQuiz = Quiz::factory()->forCourse($foreignCourse)->published()->create();
        $foreignQuestion = Question::factory()->by($foreignCourse->author)->create();
        $foreignQuiz->questions()->attach($foreignQuestion->id, ['position' => 0]);
        $foreignEmployee = User::factory()->employee()->for($foreignCourse->organization)->create();
        $foreignCourse->assignments()->create(['user_id' => $foreignEmployee->id]);
        app(AttemptService::class)->submit(app(AttemptService::class)->start($foreignQuiz, $foreignEmployee));

        $summary = app(QuizAnalytics::class)->summary(new AnalyticsFilter($this->trainer));

        $this->assertSame(0, $summary['attempts']);
    }

    public function test_foreign_quiz_results_and_exports_are_forbidden(): void
    {
        $quiz = $this->quiz(Question::factory()->count(1)->by($this->trainer)->create()->all());
        $colleague = User::factory()->trainer()->for($this->course->organization)->create();

        $this->actingAs($colleague)->get(route('trainer.quizzes.results', $quiz))->assertForbidden();
        $this->actingAs($colleague)->get(route('trainer.quizzes.results.export', $quiz))->assertForbidden();
        $this->actingAs($colleague)->get(route('trainer.research.export', $quiz))->assertForbidden();
    }

    public function test_results_export_is_csv_and_audited(): void
    {
        $quiz = $this->quiz(Question::factory()->count(1)->by($this->trainer)->create()->all());
        $this->take($quiz, $this->employee('=HYPERLINK("http://evil")'), [true]);

        $response = $this->actingAs($this->trainer)->get(route('trainer.quizzes.results.export', $quiz));

        $response->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::DataExported->value]);
    }

    public function test_csv_cells_are_protected_against_formula_injection(): void
    {
        $this->assertSame("'=1+1", CsvExport::cell('=1+1'));
        $this->assertSame("'@SUM(A1)", CsvExport::cell('@SUM(A1)'));
        $this->assertSame("'-2+3", CsvExport::cell('-2+3'));
        $this->assertSame('-2,5', CsvExport::cell(-2.5));
        $this->assertSame('Kováč', CsvExport::cell('Kováč'));
    }

    public function test_pre_post_comparison_uses_first_attempts_and_pseudonyms(): void
    {
        $questions = Question::factory()->count(2)->by($this->trainer)->create()->all();
        $pre = $this->quiz($questions, QuizPurpose::PreTest);
        $post = $this->quiz($questions, QuizPurpose::PostTest);
        $pre->forceFill(['paired_quiz_id' => $post->id])->save();
        $post->forceFill(['paired_quiz_id' => $pre->id])->save();

        $a = $this->employee('Alfa');
        $b = $this->employee('Beta');

        $this->take($pre, $a, [false, false]);  // 0 %
        $this->take($pre, $a, [true, true]);    // second attempt must be ignored
        $this->take($post, $a, [true, true]);   // 100 %
        $this->take($pre, $b, [true, false]);   // 50 %
        $this->take($post, $b, [true, true]);   // 100 %

        $result = app(ResearchService::class)->comparison($pre, $post);

        $this->assertSame(2, $result['stats']['paired']);
        $this->assertEqualsWithDelta(25.0, $result['stats']['mean_pre'], 0.01);
        $this->assertEqualsWithDelta(100.0, $result['stats']['mean_post'], 0.01);
        $this->assertEqualsWithDelta(75.0, $result['stats']['mean_delta'], 0.01);
        $this->assertSame(2, $result['stats']['improved']);
        $this->assertNotNull($result['stats']['t']);
        $this->assertSame('4.A', $result['groups']->first()->group);

        $csv = $this->actingAs($this->trainer)->get(route('trainer.research.export', $pre))->assertOk()->streamedContent();

        $this->assertStringContainsString($a->research_code, $csv);
        $this->assertStringNotContainsString('Alfa', $csv);
        $this->assertStringNotContainsString($a->email, $csv);
        // header + (1 pre + 1 post attempt) * 2 questions * 2 employees
        $this->assertSame(1 + 8, count(array_filter(explode("\n", trim($csv)))));
    }

    public function test_trainer_can_override_points_and_it_is_audited(): void
    {
        $quiz = $this->quiz(Question::factory()->count(2)->by($this->trainer)->create()->all());
        $attempt = $this->take($quiz, $this->employee(), [true, false]);
        $answer = $attempt->answers()->where('is_correct', false)->first();

        $this->actingAs($this->trainer)
            ->patch(route('trainer.attempts.answers.score', [$attempt, $answer]), ['points' => 1])
            ->assertSessionHas('success');

        $attempt->refresh();
        $this->assertEquals(100, $attempt->percentage);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::AttemptScoreChanged->value, 'auditable_id' => $attempt->id]);

        $this->actingAs($this->trainer)
            ->patch(route('trainer.attempts.answers.score', [$attempt, $answer]), ['points' => 5])
            ->assertSessionHasErrors('points');
    }

    public function test_employee_cannot_override_points(): void
    {
        $quiz = $this->quiz(Question::factory()->count(1)->by($this->trainer)->create()->all());
        $employee = $this->employee();
        $attempt = $this->take($quiz, $employee, [false]);

        $this->actingAs($employee)
            ->patch(route('trainer.attempts.answers.score', [$attempt, $attempt->answers()->first()]), ['points' => 1])
            ->assertForbidden();
    }

    public function test_analytics_pages_and_dashboards_render(): void
    {
        $questions = Question::factory()->count(1)->by($this->trainer)->create()->all();
        $pre = $this->quiz($questions, QuizPurpose::PreTest);
        $post = $this->quiz($questions, QuizPurpose::PostTest);
        $pre->forceFill(['paired_quiz_id' => $post->id])->save();
        $employee = $this->employee();
        $attempt = $this->take($pre, $employee, [true]);
        $this->take($post, $employee, [true]);

        foreach ([route('trainer.dashboard'), route('trainer.analytics.index'), route('trainer.research.index'), route('trainer.quizzes.results', $pre), route('attempts.show', $attempt)] as $url) {
            $this->actingAs($this->trainer)->get($url)->assertOk();
        }

        $this->actingAs($employee)->get(route('employee.dashboard'))->assertOk()->assertSee($this->course->title);
        $this->actingAs(User::factory()->organizationAdmin()->for($this->course->organization)->create())->get(route('organization.dashboard'))->assertOk();
        $this->actingAs(User::factory()->superAdmin()->create())->get(route('admin.dashboard'))->assertOk();
    }
}
