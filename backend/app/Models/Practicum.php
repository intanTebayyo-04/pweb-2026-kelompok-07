<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Practicum extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function classes(): HasMany
    {
        return $this->hasMany(PracticumClass::class, 'practicum_id');
    }
}