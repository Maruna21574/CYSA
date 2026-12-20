<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Enums\Difficulty;
use App\Enums\MaterialType;
use App\Models\Category;
use App\Models\Course;
use App\Models\Department;
use App\Models\User;
use App\Services\Library\CourseLibrary;
use Illuminate\Database\Seeder;

/**
 * Demo course "Základy kybernetickej bezpečnosti" with five chapters, assigned to the sales department.
 */
class DemoCourseSeeder extends Seeder
{
    public function run(CourseLibrary $library): void
    {
        $trainer = User::where('email', 'skolitel@cysa.test')->firstOrFail();
        $department = Department::where('organization_id', $trainer->organization_id)->where('name', 'Obchodné oddelenie')->firstOrFail();

        $course = Course::where('organization_id', $trainer->organization_id)->where('slug', 'zaklady-kybernetickej-bezpecnosti')->first();

        if ($course) {
            return;
        }

        $course = new Course([
            'title' => 'Základy kybernetickej bezpečnosti',
            'description' => 'Praktický kurz o tom, ako sa chrániť na internete: heslá, phishing, sociálne inžinierstvo, sociálne siete a osobné údaje.',
            'difficulty' => Difficulty::Beginner,
            'category_id' => Category::whereNull('organization_id')->where('slug', 'kyberneticka-bezpecnost')->value('id'),
            'sequential_chapters' => true,
        ]);
        $course->organization_id = $trainer->organization_id;
        $course->author_id = $trainer->id;
        $course->status = CourseStatus::Published;
        $course->certificate_enabled = true;
        $course->certificate_min_percentage = 70;
        $course->published_at = now();
        $course->save();

        $library->addCover($course);

        [$passwords, $phishing, $engineering, $networks, $data] = $library->lessons('zaklady-kybernetickej-bezpecnosti');

        $modules = [
            'Ochrana účtov' => [[...$passwords, 'https://www.nbu.gov.sk']],
            'Podvody a manipulácia' => [[...$phishing, null], [...$engineering, null]],
            'Súkromie' => [[...$networks, null], [...$data, 'https://www.dataprotection.gov.sk']],
        ];

        $modulePosition = 0;

        foreach ($modules as $moduleTitle => $chapters) {
            $module = $course->modules()->create(['title' => $moduleTitle, 'position' => $modulePosition++]);

            foreach ($chapters as $position => [$title, $content, $link]) {
                $chapter = $module->chapters()->make([
                    'title' => $title,
                    'content' => $content,
                    'position' => $position,
                    'estimated_minutes' => 3,
                    'requires_previous' => true,
                    'is_published' => true,
                ]);
                $chapter->course_id = $course->id;
                $chapter->save();

                if ($link) {
                    $chapter->materials()->create([
                        'type' => MaterialType::Link,
                        'title' => str_contains($link, 'nbu') ? 'Národný bezpečnostný úrad – kybernetická bezpečnosť' : 'Úrad na ochranu osobných údajov SR',
                        'url' => $link,
                        'position' => 0,
                        'uploaded_by' => $trainer->id,
                    ]);
                }
            }
        }

        $course->assignments()->create(['department_id' => $department->id, 'assigned_by' => $trainer->id, 'due_at' => now()->addMonth()]);
    }
}
