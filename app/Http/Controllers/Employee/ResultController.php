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
            ->with('quiz.course:id,title,cover_path')
            ->latest('started_at')
            ->paginate(20);

        // Statistics and the chart cover every attempt whose score the employee may see, newest first.
        $scored = QuizAttempt::where('user_id', $request->user()->id)
            ->whereNotNull('finished_at')
            ->with('quiz')
            ->latest('started_at')
            ->get()
            ->filter(fn (QuizAttempt $attempt): bool => $attempt->scoreIsVisible())
            ->values();

        return view('employee.results.index', ['attempts' => $attempts, 'scored' => $scored]);
    }
}
