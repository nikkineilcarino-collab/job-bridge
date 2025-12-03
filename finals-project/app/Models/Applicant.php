<?php

namespace App\Models;

use App\Models\Contract;
use App\Models\Conversation;
use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Applicant extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicantFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'headline',
        'contact_info',
        'location',
        'education',
        'experience_years',
        'bio',
        'availability',
        'resume_path',
        'skills',
        'education_level',
        'experience_summary',
        'expected_salary',
        'employment_preference',
        'languages',
        'preferred_roles',
        'preferred_locations',
        'employment_types',
        'work_setup_preference',
        'expected_salary_min',
        'expected_salary_max',
        'job_alert_frequency',
        'profile_visibility',
        'resume_visibility',
        'contactable_by_employers',
        'notify_application_updates',
        'notify_new_messages',
        'notify_new_matches',
        'two_factor_enabled',
    ];

    protected $casts = [
        'experience_years' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)
            ->withPivot('proficiency')
            ->withTimestamps();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function jobs(): BelongsToMany
    {
        return $this->belongsToMany(Job::class, 'applications')
            ->withPivot(['status', 'apply_date'])
            ->withTimestamps();
    }

    public function savedJobs(): BelongsToMany
    {
        return $this->belongsToMany(Job::class, 'saved_jobs', 'applicant_id', 'job_id')
            ->withTimestamps();
    }

    public function interviews(): HasManyThrough
    {
        return $this->hasManyThrough(Interview::class, Application::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }
}
