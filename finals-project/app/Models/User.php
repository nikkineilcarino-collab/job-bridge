<?php

namespace App\Models;

use App\Models\Applicant;
use App\Models\Dispute;
use App\Models\EmployeeProfile;
use App\Models\Employer;
use App\Models\EmployerProfile;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'user_type',
        'is_suspended',
        'phone',
        'address',
        'language_preference',
        'avatar',
        'bio',
        'preferences',
        'links',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'preferences' => 'array',
            'is_suspended' => 'boolean',
        ];
    }

    public const TYPE_EMPLOYER = 'employer';
    public const TYPE_EMPLOYEE = 'employee';

    /**
     * Reported disputes relationship.
     */
    public function disputesReported()
    {
        return $this->hasMany(Dispute::class, 'reported_by');
    }

    public function applicantProfile()
    {
        return $this->hasOne(Applicant::class);
    }

    /**
     * Alias for applicant profile (backwards compatibility).
     */
    public function applicant()
    {
        return $this->hasOne(Applicant::class);
    }

    public function employer()
    {
        return $this->hasOne(Employer::class);
    }

    public function employerProfile()
    {
        return $this->hasOne(EmployerProfile::class);
    }

    public function employeeProfile()
    {
        return $this->hasOne(EmployeeProfile::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;

        return in_array($this->role, $roles, true);
    }

    public function isEmployer(): bool
    {
        return $this->user_type === self::TYPE_EMPLOYER;
    }

    public function isEmployee(): bool
    {
        return $this->user_type === self::TYPE_EMPLOYEE;
    }

    public function needsRoleSelection(): bool
    {
        if ($this->hasRole('admin')) {
            return false;
        }

        return is_null($this->user_type);
    }

    public function requiresProfileSetup(): bool
    {
        return false;
    }

    public function hasCompletedProfile(): bool
    {
        return true;
    }

    /**
     * Ensure the user has an employer record with sensible defaults.
     */
    public function ensureEmployerAccount(): Employer
    {
        return $this->employer()->firstOrCreate(
            ['user_id' => $this->id],
            [
                'company_name' => $this->name ? "{$this->name} Company" : 'My Company',
                'contact_email' => $this->email,
            ]
        );
    }

    /**
     * Ensure the user has an applicant profile.
     */
    public function ensureApplicantProfile(): Applicant
    {
        return $this->applicantProfile()->firstOrCreate([
            'user_id' => $this->id,
        ]);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
}
