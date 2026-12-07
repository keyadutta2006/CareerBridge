<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    protected $fillable = [
    'type', 'title', 'company', 'location',
    'min_cgpa', 'year_requirement', 'last_date',
];
}
