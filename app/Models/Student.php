<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'user_id',
        'roll_number',
        'course',
        'department',
        'batch',
        'cgpa',
        'skills',
        'qualifications',
        'resume_path',
        'about',
        'is_verified',
    ];

    protected $casts = [
        'cgpa' => 'float',
        'is_verified' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}