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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Copies the ready-made courses (library.php) into a company. Each company gets its own copy,
 * which its trainers may edit; courses it already has are left untouched.
 */
class CourseLibrary
{
    private const PREFIX = 'kniznica-';

    public function __construct(private QuestionService $questions) {}

    /**
     * What the library contains, for the public demo page.
     *
     * @return list<array{slug: string, title: string, description: string, lessons: int}>
     */
    public function catalogue(): array
    {
        $library = require __DIR__.'/library.php';

        return array_map(fn (array $data): array => [
            'slug' => $data['slug'],
            'title' => $data['title'],
            'description' => $data['description'],
            'lessons' => count($this->lessons($data['slug'])),
        ], [$library['programme'], ...$library['courses']]);
    }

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

        $this->addCover($course);
        $lessons = $this->lessons($data['slug']);

        foreach ($lessons as $position => [$title, $content]) {
            $isLast = $position === array_key_last($lessons);

            if ($isLast) {
                $content .= $this->sourceList($data['sources'], $sources);
            }

            $chapter = $module->chapters()->make([
                'title' => $title,
                'content' => $content,
                'position' => $position,
                'estimated_minutes' => $this->readingMinutes($content),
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
     * Brings the texts and covers of already installed library courses up to date.
     * Overwrites the company's own edits of those lessons, so it runs only on request.
     *
     * @return int number of lessons rewritten
     */
    public function refresh(Organization $organization): int
    {
        $library = require __DIR__.'/library.php';
        $updated = 0;

        foreach ([$library['programme'], ...$library['courses']] as $data) {
            $course = Course::where('organization_id', $organization->id)->where('slug', $data['slug'])->first();

            if (! $course) {
                continue;
            }

            $this->addCover($course);

            $lessons = $this->lessons($data['slug']);
            $chapters = $course->chapters()->orderBy('position')->orderBy('id')->get();

            foreach ($chapters as $index => $chapter) {
                if (! isset($lessons[$index])) {
                    continue;
                }

                [$title, $content] = $lessons[$index];

                if ($index === array_key_last($lessons)) {
                    $content .= $this->sourceList($data['sources'], $library['sources']);
                }

                $chapter->forceFill(['title' => $title, 'content' => $content, 'estimated_minutes' => $this->readingMinutes($content)])->save();
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * Lessons of a course: every "# Title" in its Markdown file starts one.
     *
     * @return list<array{string, string}> title and HTML
     */
    public function lessons(string $slug): array
    {
        $markdown = str_replace("\r\n", "\n", (string) file_get_contents(__DIR__.'/lessons/'.$slug.'.md'));
        $parts = preg_split('/^# /m', $markdown, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_map(function (string $part): array {
            [$title, $body] = explode("\n", $part, 2);

            return [trim($title), Str::markdown($body)];
        }, $parts);
    }

    /**
     * @param  list<string>  $keys
     * @param  array<string, array{string, string}>  $sources
     */
    private function sourceList(array $keys, array $sources): string
    {
        $links = array_map(fn (string $key): string => '<li><a href="'.$sources[$key][1].'">'.e($sources[$key][0]).'</a></li>', $keys);

        return '<h2>Zdroje a ďalšie čítanie</h2><ul>'.implode('', $links).'</ul>';
    }

    private function readingMinutes(string $html): int
    {
        $words = count(preg_split('/\s+/u', trim(strip_tags($html))) ?: []);

        return max(2, (int) ceil($words / 130));
    }

    public function addCover(Course $course): void
    {
        $file = __DIR__.'/covers/'.$course->slug.'.jpg';

        if (! is_file($file)) {
            return;
        }

        $path = "courses/{$course->id}/cover/".Str::uuid().'.jpg';
        Storage::disk(config('cysa.materials.disk'))->put($path, (string) file_get_contents($file));
        $previous = $course->cover_path;
        $course->forceFill(['cover_path' => $path])->save();

        if ($previous !== null) {
            Storage::disk(config('cysa.materials.disk'))->delete($previous);
        }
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
