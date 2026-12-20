<?php

namespace App\Http\Controllers\Trainer;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Services\Library\CourseLibrary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseLibraryController extends Controller
{
    /**
     * Adds the ready-made courses to the administrator's own company.
     */
    public function __invoke(Request $request, CourseLibrary $library): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->role === UserRole::OrganizationAdmin && $user->organization !== null, 403);

        $added = $library->install($user->organization, $user);

        return redirect()->route('trainer.courses.index')
            ->with('status', __('Pridané hotové kurzy: :count. Priraďte ich oddeleniam, aby ich zamestnanci videli.', ['count' => $added]));
    }
}
