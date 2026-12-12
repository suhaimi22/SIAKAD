<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'class_name',
        'grade',
        'academic_year',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }
    
    public function gradeComponents(): HasMany
    {
        return $this->hasMany(GradeComponent::class, 'class_id');
    }

    public function gradeFinalizations(): HasMany
    {
        return $this->hasMany(GradeFinalization::class, 'class_id');
    }

    public function studentHistories(): HasMany
    {
        return $this->hasMany(StudentClassHistory::class, 'class_id');
    }
}
