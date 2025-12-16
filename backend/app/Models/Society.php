<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Society extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;

    public function regional() {
        return $this->belongsTo(Regional::class);
    }

    public function validation(){
        return $this->hasOne(Validation::class);
    }

    public function apply_positions(){
        return $this->hasMany(JobApplyPosition::class, 'society_id');
    }

    public function apply_society(){
        return $this->hasOne(JobApplySociety::class, 'society_id');
    }
}
