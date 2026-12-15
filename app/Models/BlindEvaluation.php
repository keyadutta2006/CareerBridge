<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlindEvaluation extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'application_id',
        'evaluator_id',
        'technical_score',
        'communication_score',
        'problem_solving_score',
        'cultural_fit_score',
        'strengths',
        'weaknesses',
        'overall_feedback',
        'recommendation',
        'is_anonymous',
    ];

    protected $casts = [
        'technical_score' => 'integer',
        'communication_score' => 'integer',
        'problem_solving_score' => 'integer',
        'cultural_fit_score' => 'integer',
        'is_anonymous' => 'boolean',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function averageScore(): float
    {
        return ($this->technical_score + $this->communication_score + $this->problem_solving_score + $this->cultural_fit_score) / 4;
    }
}