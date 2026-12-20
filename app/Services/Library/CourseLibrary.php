<?php

namespace App\Services\Library;

use App\Enums\CourseStatus;
use App\Enums\Difficulty;
use App\Enums\MaterialType;
use App\Enums\QuestionType;
use App\Enums\QuizPurpose;
use App\Enums\QuizStatus;
use App\Enums\ResultVisibility;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Course;
use App\Models\Organization;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Topic;
use App\Models\User;
use App\Services\Questions\QuestionService;
use Illuminate\Support\Facades\DB;

/**
 * Copies the ready-made courses (library.php) into a company. Each company gets its own copy,
 * which its trainers may edit; courses it already has are left untouched.
 */
class CourseLibrary
{
    private const PREFIX = 'kniznica-';

    public function __construct(private QuestionService $questions) {}

    public function isInstalled(Organization $organization): bool
    {
        return Course::withTrashed()
            ->where('organization_id', $organization->id)
            ->where('slug', 'like', self::PREFIX.'%')
            ->exists();
    }

    /**
     * The person the installed courses belong to: the company administrator, otherwise a trainer.
     */
    public function authorFor(Organization $organization): ?User
    {
        $staff = User::where('organization_id', $organization->id)->where('is_active', true);

        return (clone $staff)->where('role', UserRole::OrganizationAdmin)->first()
            ?? $staff->where('role', UserRole::Trainer)->first();
    }

    /**
     * @return int number of courses added
     */
    public function install(Organization $organization, User $author): int
    {
        /** @var array{sources: array<string, array{string, string}>, courses: list<array<string, mixed>>, programme: array<string, mixed>, assessment: list<array{string, array<int, mixed>}>} $library */
        $library = require __DIR__.'/library.php';
        $topics = Topic::pluck('id', 'slug')->all();
        $categoryId = Category::whereNull('organization_id')->where('slug', 'kyberneticka-bezpecnost')->value('id');

        return DB::transaction(function () use ($organization, $author, $library, $topics, $categoryId): int {
            $added = 0;

            foreach ([$library['programme'], ...$library['courses']] as $data) {
                if (Course::withTrashed()->where('organization_id', $organization->id)->where('slug', $data['slug'])->exists()) {
                    continue;
                }

                $course = $this->createCourse($organization, $author, $data, $library['sources'], $categoryId);
                $added++;

                if ($data['slug'] === $library['programme']['slug']) {
                    $this->createAssessment($course, $library['assessment'], $topics);

                    continue;
                }

                $questions = array_map(fn (array $row): Question => $this->createQuestion($course, $row, $topics[$data['topic']]), $data['questions']);

                $this->createQuiz($course, 'Záverečný test: '.$data['title'], QuizPurpose::Graded, $questions, [
                    'pass_percentage' => 70, 'max_attempts' => 3, 'shuffle_questions' => true, 'shuffle_options' => true,
                ]);
            }

            return $added;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, array{string, string}>  $sources
     */
    private function createCourse(Organization $organization, User $author, array $data, array $sources, ?int $categoryId): Course
    {
        $course = new Course([
            'title' => $data['title'],
            'description' => $data['description'],
            'difficulty' => Difficulty::Beginner,
            'category_id' => $categoryId,
            'sequential_chapters' => true,
        ]);
        $course->slug = $data['slug'];
        $course->organization_id = $organization->id;
        $course->author_id = $author->id;
        $course->status = CourseStatus::Published;
        $course->certificate_enabled = true;
        $course->certificate_min_percentage = 70;
        $course->published_at = now();
        $course->save();

        $module = $course->modules()->create(['title' => 'Lekcie', 'position' => 0]);

        foreach ($data['chapters'] as $position => [$title, $content]) {
            $isLast = $position === array_key_last($data['chapters']);

            if ($isLast) {
                $links = array_map(fn (string $key): string => '<li><a href="'.$sources[$key][1].'">'.e($sources[$key][0]).'</a></li>', $data['sources']);
                $content .= '<h2>Zdroje a ďalšie čítanie</h2><ul>'.implode('', $links).'</ul>';
            }

            $chapter = $module->chapters()->make([
                'title' => $title,
                'content' => $content,
                'position' => $position,
                'estimated_minutes' => 7,
                'requires_previous' => true,
                'is_published' => true,
            ]);
            $chapter->course_id = $course->id;
            $chapter->save();

            if ($isLast) {
                foreach ($data['sources'] as $order => $key) {
                    $chapter->materials()->create([
                        'type' => MaterialType::Link,
                        'title' => $sources[$key][0],
                        'url' => $sources[$key][1],
                        'position' => $order,
                        'uploaded_by' => $author->id,
                    ]);
                }
            }
        }

        return $course;
    }

    /**
     * @param  array<int, mixed>  $row
     */
    private function createQuestion(Course $course, array $row, int $topicId): Question
    {
        [$kind, $body] = $row;

        if ($kind === 'tf') {
            [, , $isTrue, $explanation] = $row;
            $type = QuestionType::TrueFalse;
            $options = [['body' => 'Pravda', 'is_correct' => $isTrue], ['body' => 'Nepravda', 'is_correct' => ! $isTrue]];
        } else {
            [, , $choices, $explanation] = $row;
            $type = $kind === 'multi' ? QuestionType::MultipleChoice : QuestionType::SingleChoice;
            $options = array_map(fn (string $choice): array => [
                'body' => ltrim($choice, '*'),
                'is_correct' => str_starts_with($choice, '*'),
            ], $choices);
        }

        $question = new Question;
        $question->organization_id = $course->organization_id;
        $question->author_id = $course->author_id;

        return $this->questions->save($question, [
            'course_id' => $course->id,
            'type' => $type,
            'body' => $body,
            'explanation' => $explanation,
            'default_points' => 1,
        ], $options, [$topicId], '');
    }

    /**
     * @param  list<array{string, array<int, mixed>}>  $rows
     * @param  array<string, int>  $topics
     */
    private function createAssessment(Course $course, array $rows, array $topics): void
    {
        $questions = array_map(fn (array $row): Question => $this->createQuestion($course, $row[1], $topics[$row[0]]), $rows);

        $pre = $this->createQuiz($course, 'Vstupný test', QuizPurpose::PreTest, $questions, [
            'max_attempts' => 1, 'show_correct_answers' => ResultVisibility::Never,
        ]);
        $post = $this->createQuiz($course, 'Výstupný test', QuizPurpose::PostTest, $questions, [
            'max_attempts' => 2, 'pass_percentage' => 70, 'shuffle_questions' => true, 'paired_quiz_id' => $pre->id,
        ]);
        $pre->forceFill(['paired_quiz_id' => $post->id])->save();
    }

    /**
     * @param  list<Question>  $questions
     * @param  array<string, mixed>  $settings
     */
    private function createQuiz(Course $course, string $title, QuizPurpose $purpose, array $questions, array $settings): Quiz
    {
        $quiz = new Quiz([
            'course_id' => $course->id,
            'title' => $title,
            'purpose' => $purpose,
            'pass_percentage' => 60,
            ...$settings,
        ]);
        $quiz->organization_id = $course->organization_id;
        $quiz->author_id = $course->author_id;
        $quiz->status = QuizStatus::Published;
        $quiz->published_at = now();
        $quiz->save();

        foreach ($questions as $position => $question) {
            $quiz->questions()->attach($question->id, ['position' => $position]);
        }

        return $quiz;
    }
}
