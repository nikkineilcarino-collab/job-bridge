<?php

namespace App\Models;

use App\Models\Contract;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class Application extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'job_id',
        'applicant_id',
        'status',
        'status_changed_at',
        'apply_date',
        'cover_letter',
        'skill_snapshot',
        'notes',
    ];

    protected $casts = [
        'apply_date' => 'date',
        'skill_snapshot' => 'array',
        'status_changed_at' => 'datetime',
    ];

    protected static ?bool $hasStatusChangedColumn = null;

    protected static function booted(): void
    {
        static::saving(function (Application $application) {
            if ($application->isDirty('status') && static::statusChangedColumnExists()) {
                $application->status_changed_at = now();
            }
        });
    }

    protected static function statusChangedColumnExists(): bool
    {
        if (static::$hasStatusChangedColumn === null) {
            static::$hasStatusChangedColumn = Schema::hasColumn('applications', 'status_changed_at');
        }

        return static::$hasStatusChangedColumn;
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class);
    }
}
