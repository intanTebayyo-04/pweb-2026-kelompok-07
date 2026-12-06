<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meeting extends Model
{
    protected $fillable = [
        'class_id',
        'meeting_number',
        'meeting_date',
        'topic',
        'start_time',
        'end_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'meeting_number' => 'integer',
        ];
    }

    public function practicumClass(): BelongsTo
    {
        return $this->belongsTo(
            PracticumClass::class,
            'class_id'
        );
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(
            Attendance::class,
            'meeting_id'
        );
    }
}
