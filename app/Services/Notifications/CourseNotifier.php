<?php

namespace App\Services\Notifications;

use App\Enums\DepartmentRole;
use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\User;
use App\Notifications\AnnouncementNotification;
use App\Notifications\CourseAssignedNotification;
use App\Notifications\MaterialAddedNotification;
use App\Notifications\QuizPublishedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Sends course related notifications to the employees who actually have access to the course.
 * Nothing is sent while the course (or the chapter / quiz) is not visible to employees.
 */
class CourseNotifier
{
    /**
     * Active employees of the course: directly assigned or members of an assigned department.
     *
     * @return Builder<User>
     */
    public function employees(Course $course, ?CourseAssignment $only = null): Builder
    {
        $assignments = $only ? collect([$only]) : $course->assignments()->get();

        return User::query()
            ->where('organization_id', $course->organization_id)
            ->where('role', UserRole::Employee)
            ->active()
            ->where(fn (Builder $query) => $query
                ->whereIn('id', $assignments->pluck('user_id')->filter())
                ->orWhereIn('id', DB::table('department_user')
                    ->whereIn('department_id', $assignments->pluck('department_id')->filter())
                    ->where('role', DepartmentRole::Employee->value)
                    ->select('user_id')));
    }

    public function courseAvailable(Course $course, ?CourseAssignment $only = null): void
    {
        if ($course->isPublished()) {
            $this->send($this->employees($course, $only)->get(), new CourseAssignedNotification($course));
        }
    }

    public function quizPublished(Quiz $quiz): void
    {
        if ($quiz->isPublished() && $quiz->course->isPublished()) {
            $this->send($this->employees($quiz->course)->get(), new QuizPublishedNotification($quiz));
        }
    }

    public function materialAdded(Material $material): void
    {
        $chapter = $material->chapter;

        if ($chapter->is_published && $chapter->course->isPublished()) {
            $this->send($this->employees($chapter->course)->get(), new MaterialAddedNotification($material));
        }
    }

    public function announcement(Announcement $announcement): void
    {
        $this->send($this->employees($announcement->course)->get(), new AnnouncementNotification($announcement));
    }

    /**
     * @param  Collection<int, User>  $users
     */
    private function send(Collection $users, object $notification): void
    {
        if ($users->isNotEmpty()) {
            Notification::send($users, $notification);
        }
    }
}
