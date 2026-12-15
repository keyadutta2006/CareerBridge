<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Placement extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'location',
        'salary_package',
        'eligibility',
        'skills',
        'deadline',
        'is_published',
    ];

    protected $casts = [
        'salary_package' => 'float',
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