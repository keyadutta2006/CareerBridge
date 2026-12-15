<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkProof extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $table = 'workproofs';
    
    protected $fillable = [
        'student_id',
        'application_id',
        'title',
        'description',
        'proof_type',
        'file_path',
        'blockchain_hash',
        'blockchain_tx_id',
        'blockchain_network',
        'verified_at',
        'verified_by',
        'status',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}