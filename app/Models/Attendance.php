<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    /**
     * Kolom yang dapat diisi melalui proses mass assignment.
     */
    protected $fillable = [
        'student_id',
        'schedule_id',
        'date',
        'status',
        'note',
    ];

    /**
     * Menghubungkan absensi dengan data siswa.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Menghubungkan absensi dengan jadwal mengajar.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}