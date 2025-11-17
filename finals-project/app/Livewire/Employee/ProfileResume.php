<?php

namespace App\Livewire\Employee;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileResume extends Component
{
    use WithFileUploads;

    public string $headline = '';
    public string $summary = '';
    public string $skills = '';
    public string $experience = '';
    public string $education = '';
    public $resume;

    public function mount(): void
    {
        $user = auth()->user();
        $applicant = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        $this->headline = $applicant->headline ?? '';
        $this->summary = $user->bio ?? '';
        $this->skills = collect($applicant->skills->pluck('name'))->implode(', ');
        $this->experience = $applicant->experience_years ? $applicant->experience_years . ' years experience' : '';
        $this->education = $applicant->education ?? '';
    }

    public function save(): void
    {
        $data = $this->validate([
            'headline' => ['required', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'string', 'max:500'],
            'experience' => ['nullable', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        $user = auth()->user();
        $applicant = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        $user->bio = $data['summary'];
        $user->save();

        $applicant->headline = $data['headline'];
        $applicant->education = $data['education'];
        $applicant->save();

        if ($this->resume) {
            $path = $this->resume->store('resumes', 'public');
            $applicant->resume_path = $path;
            $applicant->save();
        }

        session()->flash('status', 'Profile saved successfully!');
    }

    public function render()
    {
        return view('livewire.employee.profile-resume')
            ->layout('layouts.employee', ['title' => 'Profile & resume']);
    }
}
