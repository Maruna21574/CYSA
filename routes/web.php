<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\AttemptResultController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\Employee;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialProgressController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Organization;
use App\Http\Controllers\Organization\DepartmentController;
use App\Http\Controllers\Organization\EmployeeImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionImageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Trainer;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifyCertificateController;
use App\Livewire;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use Illuminate\Support\Facades\Route;

// Public website.
Route::get('/', [LandingController::class, 'show'])->name('home');
Route::view('/sluzby', 'site.services')->name('site.services');
Route::get('/sluzby/{slug}', [LandingController::class, 'service'])->name('site.service');
Route::view('/ukazka', 'site.demo')->name('site.demo');
Route::post('/ukazka/odist', [DemoController::class, 'leave'])->name('demo.leave');
Route::post('/ukazka/{role}', [DemoController::class, 'start'])
    ->whereIn('role', ['zamestnanec', 'admin'])
    ->middleware('throttle:20,10')
    ->name('demo.start');
Route::view('/o-nas', 'site.about')->name('site.about');
Route::view('/kurzy', 'site.courses')->name('site.courses');
Route::get('/kurzy/{slug}', [LandingController::class, 'topic'])->name('site.topic');
Route::view('/ako-to-funguje', 'site.how')->name('site.how');
Route::view('/kontakt', 'site.contact')->name('site.contact');
Route::get('/sitemap.xml', [LandingController::class, 'sitemap'])->name('sitemap');
Route::view('/pristup', 'access-request')->name('access.request');
Route::post('/kontakt', [LandingController::class, 'contact'])->middleware('throttle:5,10')->name('contact.store');

// Public certificate verification (only validity, holder, course and date are shown).
Route::get('/verify-certificate/{code?}', VerifyCertificateController::class)
    ->middleware('throttle:30,1')
    ->name('certificates.verify');

/*
|--------------------------------------------------------------------------
| Authentication (no public registration - accounts are created by admins)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::livewire('/login', Login::class)->name('login');
    Route::livewire('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::livewire('/reset-password/{token}', ResetPassword::class)->name('password.reset');
    Route::livewire('/invitation/{token}', ResetPassword::class)->defaults('invitation', true)->name('invitation.accept');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', LogoutController::class)->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Switching to a lower-role account and back; who may switch to whom is decided by Impersonation.
    Route::get('/prepnut-ucet', [ImpersonationController::class, 'index'])->name('impersonation.index');
    Route::post('/prepnut-ucet/spat', [ImpersonationController::class, 'stop'])->name('impersonation.stop');
    Route::post('/prepnut-ucet/{user}', [ImpersonationController::class, 'start'])
        ->whereNumber('user')
        ->middleware('throttle:30,1')
        ->name('impersonation.start');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');

    Route::get('/search', SearchController::class)->middleware('throttle:60,1')->name('search');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/export', [ProfileController::class, 'export'])->middleware('throttle:5,1')->name('profile.export');
    Route::put('/profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('profile.password');

    /*
    | Account management - super admin (everyone) and organization admin (own organization).
    | Which records each of them may touch is decided by UserPolicy.
    */
    Route::middleware('role:super_admin,organization_admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::post('/users/{user}/invitation', [UserController::class, 'sendInvitation'])
            ->middleware('throttle:10,1')
            ->name('users.invitation');
        Route::post('/users/{user}/anonymize', [UserController::class, 'anonymize'])->name('users.anonymize');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:super_admin')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::resource('organizations', OrganizationController::class)->except('show');
        Route::view('/audit-logs', 'admin.audit-logs')->name('audit-logs.index');
        Route::get('/settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
    });

    Route::prefix('organization')->name('organization.')->middleware('role:organization_admin')->group(function () {
        Route::get('/', Organization\DashboardController::class)->name('dashboard');
        Route::resource('departments', DepartmentController::class);
        Route::get('/settings', [Organization\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Organization\SettingsController::class, 'update'])->name('settings.update');
        Route::get('/employees/import', [EmployeeImportController::class, 'create'])->name('employees.import');
        Route::post('/employees/import', [EmployeeImportController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('employees.import.store');
    });

    Route::prefix('trainer')->name('trainer.')->middleware('role:trainer,organization_admin')->group(function () {
        Route::get('/', Trainer\DashboardController::class)->name('dashboard');

        Route::post('/library', Trainer\CourseLibraryController::class)->name('library.store');
        Route::resource('courses', Trainer\CourseController::class);
        Route::patch('/courses/{course}/status', Trainer\CourseStatusController::class)->name('courses.status');
        Route::get('/courses/{course}/assignments', [Trainer\CourseController::class, 'assignments'])->name('courses.assignments');
        Route::controller(Trainer\ChapterController::class)
            ->prefix('/courses/{course}/chapters')
            ->name('courses.chapters.')
            ->scopeBindings()
            ->group(function () {
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{chapter}/edit', 'edit')->name('edit');
                Route::put('/{chapter}', 'update')->name('update');
                Route::delete('/{chapter}', 'destroy')->name('destroy');
            });

        Route::livewire('/questions', Livewire\Trainer\QuestionBank::class)->name('questions.index');
        Route::livewire('/questions/create', Livewire\Trainer\QuestionEditor::class)->name('questions.create');
        Route::livewire('/questions/{question}/edit', Livewire\Trainer\QuestionEditor::class)->name('questions.edit');

        Route::resource('quizzes', Trainer\QuizController::class);
        Route::patch('/quizzes/{quiz}/status', Trainer\QuizStatusController::class)->name('quizzes.status');
        Route::get('/quizzes/{quiz}/results', [Trainer\QuizResultController::class, 'show'])->name('quizzes.results');
        Route::get('/quizzes/{quiz}/results/export', [Trainer\QuizResultController::class, 'export'])
            ->middleware('throttle:20,1')
            ->name('quizzes.results.export');
        Route::patch('/attempts/{attempt}/answers/{answer}/score', Trainer\AnswerScoreController::class)
            ->scopeBindings()
            ->name('attempts.answers.score');

        Route::get('/courses/{course}/announcements', [Trainer\AnnouncementController::class, 'index'])->name('courses.announcements.index');
        Route::post('/courses/{course}/announcements', [Trainer\AnnouncementController::class, 'store'])
            ->middleware('throttle:20,1')
            ->name('courses.announcements.store');
        Route::delete('/courses/{course}/announcements/{announcement}', [Trainer\AnnouncementController::class, 'destroy'])
            ->scopeBindings()
            ->name('courses.announcements.destroy');

        Route::get('/courses/{course}/certificate', [Trainer\CourseCertificateController::class, 'edit'])->name('courses.certificate.edit');
        Route::put('/courses/{course}/certificate', [Trainer\CourseCertificateController::class, 'update'])->name('courses.certificate.update');
        Route::post('/certificates/{certificate}/revoke', [CertificateController::class, 'revoke'])->name('certificates.revoke');

        Route::get('/ai', [Trainer\AiGenerationController::class, 'index'])->name('ai.index');
        Route::get('/ai/create', [Trainer\AiGenerationController::class, 'create'])->name('ai.create');
        Route::post('/ai', [Trainer\AiGenerationController::class, 'store'])->middleware('throttle:5,1')->name('ai.store');
        Route::get('/ai/{generation}', [Trainer\AiGenerationController::class, 'show'])->name('ai.show');

        Route::get('/analytics', [Trainer\AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/research', [Trainer\ResearchController::class, 'index'])->name('research.index');
        Route::get('/research/{quiz}/export', [Trainer\ResearchController::class, 'export'])
            ->middleware('throttle:20,1')
            ->name('research.export');
    });

    Route::prefix('employee')->name('employee.')->middleware('role:employee')->group(function () {
        Route::get('/', Employee\DashboardController::class)->name('dashboard');
        Route::get('/courses', [Employee\CourseController::class, 'index'])->name('courses.index');
        Route::post('/courses/{course}/chapters/{chapter}/complete', [Employee\ChapterProgressController::class, 'store'])
            ->scopeBindings()
            ->name('chapters.complete');

        Route::get('/quizzes/{quiz}', [Employee\QuizController::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/start', [Employee\QuizController::class, 'start'])
            ->middleware('throttle:10,1')
            ->name('quizzes.start');
        Route::livewire('/attempts/{attempt}', Livewire\Employee\QuizPlayer::class)->name('attempts.play');
        Route::get('/results', [Employee\ResultController::class, 'index'])->name('results.index');
        Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::get('/achievements', Employee\AchievementController::class)->name('achievements');
    });

    /*
    | Learning pages and private files, shared by employees and trainers (preview).
    | Access is decided by CoursePolicy / ChapterPolicy / MaterialPolicy.
    */
    Route::get('/courses/{course}', [LearningController::class, 'course'])->name('courses.show');
    Route::get('/courses/{course}/chapters/{chapter}', [LearningController::class, 'chapter'])
        ->scopeBindings()
        ->name('chapters.show');
    Route::get('/courses/{course}/cover', [MaterialController::class, 'cover'])->name('courses.cover');
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::post('/materials/{material}/progress', [MaterialProgressController::class, 'store'])->name('materials.progress');
    Route::get('/questions/{question}/image', QuestionImageController::class)->name('questions.image');
    Route::get('/attempts/{attempt}', AttemptResultController::class)->name('attempts.show');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');
});
