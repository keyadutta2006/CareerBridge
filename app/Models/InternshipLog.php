<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipLog extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'application_id',
        'student_id',
        'week_number',
        'week_start_date',
        'week_end_date',
        'activities',
        'learnings',
        'challenges',
        'hours_worked',
        'mentor_signed_off',
        'mentor_id',
        'signed_off_at',
        'mentor_feedback',
        'status',
    ];

    protected $casts = [
        'week_start_date' => 'date',
        'week_end_date' => 'date',
        'signed_off_at' => 'datetime',
        'mentor_signed_off' => 'boolean',
        'hours_worked' => 'integer',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }
}