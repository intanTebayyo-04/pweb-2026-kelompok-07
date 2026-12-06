<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function pengelolaProfile(): HasOne
    {
        return $this->hasOne(PengelolaProfile::class);
    }

    public function issuedSerialNumbers(): HasMany
    {
        return $this->hasMany(SerialNumber::class, 'issued_by');
    }

    public function updatedAcademicSettings(): HasMany
    {
        return $this->hasMany(AcademicSetting::class, 'updated_by');
    }

    public function assignedMemberships(): HasMany
    {
        return $this->hasMany(ClassMembership::class, 'assigned_by');
    }

    public function recordedAttendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'recorded_by');
    }
    public function gradedGrades(): HasMany
    {
        return $this->hasMany(Grade::class, 'graded_by');
    }
}
