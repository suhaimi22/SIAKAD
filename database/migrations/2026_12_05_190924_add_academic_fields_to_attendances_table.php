<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('schedule_id')
                ->constrained('schedules')
                ->restrictOnDelete();

            $table->date('date');

            $table->enum('status', [
                'Hadir',
                'Izin',
                'Sakit',
                'Alpa',
            ]);

            $table->text('note')->nullable();

            // Mencegah absensi ganda pada jadwal dan tanggal yang sama
            $table->unique(
                ['student_id', 'schedule_id', 'date'],
                'attendance_student_schedule_date_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendance_student_schedule_date_unique');

            $table->dropForeign(['student_id']);
            $table->dropForeign(['schedule_id']);

            $table->dropColumn([
                'student_id',
                'schedule_id',
                'date',
                'status',
                'note',
            ]);
        });
    }
};
