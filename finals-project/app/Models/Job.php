<?php

namespace App\Models;

use App\Models\Contract;
use App\Models\Applicant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_OPEN = 'open';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ACTIVE = 'active';

    /**
     * Statuses that should be visible on the public job board.
     */
    private const PUBLISHED_STATUSES = [
        self::STATUS_OPEN,
        self::STATUS_PUBLISHED,
        self::STATUS_ACTIVE,
    ];

    protected $fillable = [
        'employer_id',
        'title',
        'location',
        'employment_type',
        'work_setup',
        'description',
        'requirements',
        'salary_range',
        'status',
        'posted_date',
        'metadata',
    ];

    protected $casts = [
        'posted_date' => 'date',
        'metadata' => 'array',
    ];

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)->withTimestamps();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function applicants(): BelongsToMany
    {
        return $this->belongsToMany(Applicant::class, 'applications')
            ->withPivot(['status', 'apply_date'])
            ->withTimestamps();
    }

    public function savedByApplicants(): BelongsToMany
    {
        return $this->belongsToMany(Applicant::class, 'saved_jobs', 'job_id', 'applicant_id')
            ->withTimestamps();
    }

    public function scopeSearch($query, array $filters)
    {
        return $query
            ->when($filters['keyword'] ?? null, function ($q, $keyword) {
                $q->where(function ($inner) use ($keyword) {
                    $inner->where('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('requirements', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['location'] ?? null, fn ($q, $location) => $q->where('location', 'like', "%{$location}%"))
            ->when($filters['employment_type'] ?? null, fn ($q, $type) => $q->where('employment_type', $type))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
    }

    public function matchScoreForApplicant(Applicant $applicant): int
    {
        $required = $this->skills ? $this->skills->pluck('id')->all() : [];

        if (empty($required)) {
            return 0;
        }

        $candidate = $applicant->skills ? $applicant->skills->pluck('id')->all() : [];

        if (empty($candidate)) {
            return 0;
        }

        $matches = count(array_intersect($required, $candidate));

        return (int) round(($matches / max(count($required), 1)) * 100);
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', self::PUBLISHED_STATUSES);
    }
}
