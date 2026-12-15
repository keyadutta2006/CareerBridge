<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'student_id',
        'internship_id',
        'placement_id',
        'status',
        'cover_letter',
        'interview_date',
        'interview_location',
        'interview_notes',
    ];

    protected $casts = [
        'interview_date' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class);
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }
}