<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Internship extends Model
{
    protected $fillable = [
        'company_id',
        'title',
        'description',
        'location',
        'type',
        'duration',
        'stipend',
        'eligibility',
        'skills',
        'deadline',
        'is_published',
    ];

    protected $casts = [
        'stipend' => 'float',
        'deadline' => 'date',
        'is_published' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}