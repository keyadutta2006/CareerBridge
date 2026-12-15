<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamMatchProfile extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'user_id',
        'personality_traits',
        'work_preferences',
        'values',
        'communication_style',
        'team_role_preferences',
        'bio',
        'compatibility_score',
        'matched_with',
        'matched_at',
        'status',
    ];

    protected $casts = [
        'personality_traits' => 'array',
        'work_preferences' => 'array',
        'values' => 'array',
        'communication_style' => 'array',
        'team_role_preferences' => 'array',
        'compatibility_score' => 'decimal:2',
        'matched_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(User::class, 'matched_with');
    }
}