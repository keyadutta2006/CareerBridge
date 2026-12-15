<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillGap extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'student_id',
        'target_role',
        'required_skills',
        'student_skills',
        'gap_skills',
        'recommended_resources',
        'match_score',
        'analyzed_at',
    ];

    protected $casts = [
        'required_skills' => 'array',
        'student_skills' => 'array',
        'gap_skills' => 'array',
        'recommended_resources' => 'array',
        'match_score' => 'decimal:2',
        'analyzed_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Student::class);
    }
}