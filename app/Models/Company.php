<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'industry',
        'location',
        'website',
        'description',
        'is_verified',
        'phone',
        'address',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }
}