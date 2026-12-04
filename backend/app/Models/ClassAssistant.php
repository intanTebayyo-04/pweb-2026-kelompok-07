<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassAssistant extends Model
{
    protected $fillable = [
        'class_id',
        'assistant_id',
    ];

    public function practicumClass(): BelongsTo
    {
        return $this->belongsTo(PracticumClass::class, 'class_id');
    }

    public function assistant(): BelongsTo
    {
        return $this->belongsTo(PengelolaProfile::class, 'assistant_id');
    }
}