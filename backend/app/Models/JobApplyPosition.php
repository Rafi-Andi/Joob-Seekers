<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplyPosition extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;

    public function position(){
        return $this->belongsTo(AvailablePosition::class, 'position_id');
    }
    public function apply_society(){
        return $this->belongsTo(JobApplySociety::class, 'job_apply_societies_id');
    }
}