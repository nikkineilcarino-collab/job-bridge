<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function index(Request $request)
    {
        $interviews = Interview::with('application.applicant.user', 'application.job.employer')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('mode'), fn ($q) => $q->where('mode', $request->mode))
            ->orderBy('scheduled_time')
            ->paginate($request->integer('per_page', 15));

        return response()->json($interviews);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'application_id' => ['required', 'exists:applications,id'],
            'scheduled_time' => ['required', 'date'],
            'mode' => ['required', 'in:virtual,onsite,phone'],
            'status' => ['nullable', 'in:proposed,confirmed,completed,cancelled'],
            'meeting_link' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $interview = Interview::create($data);

        return $this->respond($request, $interview->load('application.applicant.user'), 'Interview scheduled.', 201);
    }

    public function show(Interview $interview)
    {
        return response()->json(
            $interview->load('application.applicant.user', 'application.job.employer')
        );
    }

    public function update(Request $request, Interview $interview)
    {
        $data = $request->validate([
            'scheduled_time' => ['sometimes', 'date'],
            'mode' => ['sometimes', 'in:virtual,onsite,phone'],
            'status' => ['sometimes', 'in:proposed,confirmed,completed,cancelled'],
            'meeting_link' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $interview->update($data);

        return $this->respond($request, $interview->fresh('application'), 'Interview updated.');
    }

    public function destroy(Request $request, Interview $interview)
    {
        $interview->delete();

        return $this->respond($request, [], 'Interview removed.');
    }
}
