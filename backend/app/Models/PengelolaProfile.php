<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengelolaProfile extends Model
{
    protected $fillable = [
        'user_id',
        'staff_type',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classesAsLecturer(): HasMany
    {
        return $this->hasMany(PracticumClass::class, 'lecturer_id');
    }

    public function classesAsAssistant(): HasMany
    {
        return $this->hasMany(ClassAssistant::class, 'assistant_id');
    }
}