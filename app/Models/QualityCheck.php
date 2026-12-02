<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityCheck extends Model
{
    protected $table = 'quality_checks';

    protected $fillable = ['batch', 'result', 'defect', 'checked_on'];

    protected $casts = ['checked_on' => 'date'];
}
