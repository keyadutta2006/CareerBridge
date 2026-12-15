<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuidAndSoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    use HasPublicUuidAndSoftDeletes;

    protected $fillable = [
        'type',
        'title',
        'company',
        'location',
        'min_cgpa',
        'year_requirement',
        'last_date',
    ];
}
