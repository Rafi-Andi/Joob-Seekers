<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    public function category() {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    public function available_position(){
        return $this->hasMany(AvailablePosition::class);
    }

    public function apply_society(){
        return $this->hasOne(JobApplySociety::class, 'job_vacancy_id');
    }

    public function apply_positions(){
        return $this->hasMany(JobApplyPosition::class, 'job_vacancy_id');
    }
}
