<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewMemory extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'application_id',
        'student_id',
        'company_id',
        'title',
        'interview_date',
        'interview_type',
        'recording_url',
        'transcript',
        'ai_summary',
        'key_topics',
        'feedback',
        'share_token',
        'shared_at',
        'is_shared',
        'status',
    ];

    protected $casts = [
        'interview_date' => 'datetime',
        'shared_at' => 'datetime',
        'is_shared' => 'boolean',
        'key_topics' => 'array',
        'feedback' => 'array',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function generateShareToken(): string
    {
        return \Illuminate\Support\Str::random(40);
    }
}