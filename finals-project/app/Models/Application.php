<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'applicant_id',
        'cover_letter',
        'portfolio_url',
        'employer_note',
        'resume_path',
        'status',
        'status_changed_at',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function contract()
    {
        return $this->hasOne(Contract::class);
    }

    public function messages()
    {
        return $this->hasManyThrough(Message::class, Conversation::class, 'application_id', 'conversation_id');
    }

    // Convenience: employer through the job
    public function employer()
    {
        return $this->job ? $this->job->employer() : null;
    }
}
