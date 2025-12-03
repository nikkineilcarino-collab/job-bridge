<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function indexEmployee(Request $request): View
    {
        $user = $request->user();
        $applicant = $user?->applicantProfile ?? $user?->applicant;

        $applications = $applicant
            ? Application::with(['job.employer.user'])
                ->where('applicant_id', $applicant->id)
                ->latest()
                ->get()
            : collect();

        return view('employee.messages.index', compact('applications', 'applicant'));
    }

    public function showEmployee(Request $request, Application $application): View|RedirectResponse
    {
        $user = $request->user();
        if ($application->applicant?->user_id !== $user?->id) {
            return redirect()->route('employee.messages.index')->with('error', 'Unauthorized access to messages.');
        }

        // Only allow if application is shortlisted/accepted to next phase
        if (! in_array($application->status, ['reviewed', 'interview', 'offered', 'hired'], true)) {
            return redirect()->route('employee.messages.index')->with('error', 'Messaging opens once you are shortlisted.');
        }

        $conversation = Conversation::firstOrCreate(
            [
                'application_id' => $application->id,
                'job_id' => $application->job_id,
                'employer_id' => $application->job->employer_id,
                'applicant_id' => $application->applicant_id,
            ],
            [
                'subject' => $application->job->title ?? 'Application conversation',
                'last_message_at' => now(),
            ]
        );

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return view('employee.messages.show', [
            'application' => $application->load('job.employer.user'),
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function storeEmployee(Request $request, Application $application): RedirectResponse
    {
        $user = $request->user();
        if ($application->applicant?->user_id !== $user?->id) {
            return redirect()->route('employee.messages.index')->with('error', 'Unauthorized access to messages.');
        }

        if (! in_array($application->status, ['reviewed', 'interview', 'offered', 'hired'], true)) {
            return redirect()->route('employee.messages.index')->with('error', 'Messaging opens once you are shortlisted.');
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $conversation = Conversation::firstOrCreate(
            [
                'application_id' => $application->id,
                'job_id' => $application->job_id,
                'employer_id' => $application->job->employer_id,
                'applicant_id' => $application->applicant_id,
            ],
            [
                'subject' => $application->job->title ?? 'Application conversation',
                'last_message_at' => now(),
            ]
        );

        Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user->id,
            'body' => $data['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        return redirect()->back()->with('success', 'Message sent.');
    }

    public function indexEmployer(Request $request): View
    {
        $user = $request->user();
        $employer = $user?->employer;

        $applications = $employer
            ? Application::with(['job.employer.user', 'applicant.user'])
                ->whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))
                ->latest()
                ->get()
            : collect();

        return view('employer.messages.index', compact('applications', 'employer'));
    }

    public function showEmployer(Request $request, Application $application): View|RedirectResponse
    {
        $user = $request->user();
        if ($application->job?->employer?->user_id !== $user?->id) {
            return redirect()->route('employer.messages')->with('error', 'Unauthorized access to messages.');
        }

        if (! in_array($application->status, ['reviewed', 'interview', 'offered', 'hired'], true)) {
            return redirect()->route('employer.messages')->with('error', 'Messaging opens once the candidate is shortlisted.');
        }

        $conversation = Conversation::firstOrCreate(
            [
                'application_id' => $application->id,
                'job_id' => $application->job_id,
                'employer_id' => $application->job->employer_id,
                'applicant_id' => $application->applicant_id,
            ],
            [
                'subject' => $application->job->title ?? 'Application conversation',
                'last_message_at' => now(),
            ]
        );

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return view('employer.messages.show', [
            'application' => $application->load('job.employer.user', 'applicant.user'),
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function storeEmployer(Request $request, Application $application): RedirectResponse
    {
        $user = $request->user();
        if ($application->job?->employer?->user_id !== $user?->id) {
            return redirect()->route('employer.messages')->with('error', 'Unauthorized access to messages.');
        }

        if (! in_array($application->status, ['reviewed', 'interview', 'offered', 'hired'], true)) {
            return redirect()->route('employer.messages')->with('error', 'Messaging opens once the candidate is shortlisted.');
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $conversation = Conversation::firstOrCreate(
            [
                'application_id' => $application->id,
                'job_id' => $application->job_id,
                'employer_id' => $application->job->employer_id,
                'applicant_id' => $application->applicant_id,
            ],
            [
                'subject' => $application->job->title ?? 'Application conversation',
                'last_message_at' => now(),
            ]
        );

        Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user->id,
            'body' => $data['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        return redirect()->back()->with('success', 'Message sent.');
    }
}
