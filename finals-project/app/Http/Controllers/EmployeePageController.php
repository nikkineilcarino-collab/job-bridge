<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Contracts\View\View;

class EmployeePageController extends Controller
{
    public function dashboard(): View
    {
        return view('employee.dashboard');
    }

    public function savedJobs(): View
    {
        $savedJobs = Job::where('status', 'open')
            ->latest()
            ->take(8)
            ->get();

        return view('employee.saved-jobs', compact('savedJobs'));
    }

    public function messages(): View
    {
        $messages = [];

        return view('employee.messages', compact('messages'));
    }

    public function contracts(): View
    {
        $contracts = [];

        return view('employee.contracts', compact('contracts'));
    }

    public function profile(): View
    {
        return view('employee.profile');
    }

    public function settings(): View
    {
        return view('employee.settings');
    }
}
