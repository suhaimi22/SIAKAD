<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'subject_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function gradeComponents(): HasMany
    {
        return $this->hasMany(GradeComponent::class, 'subject_id');
    }

    public function gradeFinalizations(): HasMany
    {
        return $this->hasMany(GradeFinalization::class, 'subject_id');
    }
}
