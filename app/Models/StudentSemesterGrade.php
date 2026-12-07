<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentSemesterGrade extends Model
{
    protected $fillable = [
        'grade_finalization_id',
        'student_id',
        'final_score',
    ];

    protected function casts(): array
    {
        return [
            'final_score' => 'decimal:2',
        ];
    }

    public function finalization(): BelongsTo
    {
        return $this->belongsTo(
            GradeFinalization::class,
            'grade_finalization_id'
        );
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
