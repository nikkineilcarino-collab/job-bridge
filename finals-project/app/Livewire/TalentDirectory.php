<?php

namespace App\Livewire;

use App\Models\Applicant;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class TalentDirectory extends Component
{
    use WithPagination;

    public string $search = '';
    public ?string $statusMessage = null;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function performSearch(): void
    {
        $this->search = trim($this->search);
        $this->resetPage();
    }

    public function messageApplicant(int $applicantId): void
    {
        if (! auth()->check()) {
            $this->redirect(route('login'));

            return;
        }

        $user = auth()->user();

        if (! $user->isEmployer()) {
            $this->statusMessage = 'Messaging talent is available for employers only.';

            return;
        }

        $employer = $user->ensureEmployerAccount();
        $applicant = Applicant::with('user')->find($applicantId);

        if (! $applicant) {
            $this->statusMessage = 'Talent not found.';

            return;
        }

        $conversation = Conversation::firstOrCreate(
            [
                'job_id' => null,
                'application_id' => null,
                'employer_id' => $employer->id,
                'applicant_id' => $applicant->id,
            ],
            [
                'subject' => 'Talent outreach: '.($applicant->headline ?? 'JobBridge'),
                'last_message_at' => now(),
            ]
        );

        $conversation->messages()->create([
            'user_id' => $user->id,
            'body' => "Hello {$applicant->user?->name}, we'd love to connect about opportunities at ".($employer->company_name ?? 'our company').'.',
        ]);

        $conversation->update(['last_message_at' => now()]);

        $this->dispatch('conversation-updated');

        $this->redirectRoute('employer.messages.inbox', ['conversation' => $conversation->id]);
    }

    public function render(): View
    {
        $talents = Applicant::with(['user', 'skills'])
            ->whereHas('user', function ($q) {
                $q->whereNull('deleted_at')
                    ->where(function ($inner) {
                        $inner->where('user_type', 'employee')
                            ->orWhere('role', 'applicant');
                    });
            })
            ->when($this->search, function ($query) {
                $query->where(function ($inner) {
                    $inner->whereHas('user', fn ($sub) => $sub->where('name', 'like', "%{$this->search}%"))
                        ->orWhere('headline', 'like', "%{$this->search}%")
                        ->orWhere('location', 'like', "%{$this->search}%")
                        ->orWhereHas('skills', fn ($q) => $q->where('name', 'like', "%{$this->search}%"));
                });
            })
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('livewire.talent-directory', [
            'talents' => $talents,
        ]);
    }
}
