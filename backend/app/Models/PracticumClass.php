<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PracticumClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'practicum_id',
        'academic_period_id',
        'lecturer_id',
        'class_code',
    ];

    public function practicum(): BelongsTo
    {
        return $this->belongsTo(Practicum::class, 'practicum_id');
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(PengelolaProfile::class, 'lecturer_id');
    }

    public function assistants(): BelongsToMany
    {
        return $this->belongsToMany(
            PengelolaProfile::class,
            'class_assistants',
            'class_id',
            'assistant_id'
        );
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(ClassMembership::class, 'class_id');
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class, 'class_id');
    }
}