<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultController extends Controller
{
    /**
     * History of all the employee's attempts.
     */
    public function index(Request $request): View
    {
        $attempts = QuizAttempt::where('user_id', $request->user()->id)
            ->with('quiz.course:id,title')
            ->latest('started_at')
            ->paginate(20);

        return view('employee.results.index', ['attempts' => $attempts]);
    }
}
