<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameSession extends Model
{
    protected $fillable = [
        'public_id',
        'nickname',
        'mode_minutes',
        'score',
        'status',
        'question_number',
        'current_question_id',
        'started_at',
        'ends_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'mode_minutes' => 'integer',
            'score' => 'integer',
            'question_number' => 'integer',
            'started_at' => 'datetime',
            'ends_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function answers(): HasMany
    {
        return $this->hasMany(GameAnswer::class);
    }

    public function currentQuestion(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'current_question_id');
    }
}
