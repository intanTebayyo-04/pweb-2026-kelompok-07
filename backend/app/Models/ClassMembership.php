<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ClassMembership extends Model
{
    protected $fillable = [
        'class_id',
        'student_id',
        'assigned_by',
        'status',
    ];

    public function practicumClass(): BelongsTo
    {
        return $this->belongsTo(PracticumClass::class, 'class_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'membership_id');
    }

    public function grade(): HasOne
    {
        return $this->hasOne(Grade::class, 'membership_id');
    }
}