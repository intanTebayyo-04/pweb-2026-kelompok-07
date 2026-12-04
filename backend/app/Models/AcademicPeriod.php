<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicPeriod extends Model
{
    protected $fillable = [
        'semester',
        'academic_year',
    ];

    public function classes(): HasMany
    {
        return $this->hasMany(PracticumClass::class, 'academic_period_id');
    }
}