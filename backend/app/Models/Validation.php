<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Validation extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;

    public function job_category(){
        return $this->belongsTo(JobCategory::class);
    }

    public function validator(){
        return $this->belongsTo(Validator::class);
    }
}
