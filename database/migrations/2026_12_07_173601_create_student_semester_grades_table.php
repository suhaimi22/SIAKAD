<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_semester_grades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('grade_finalization_id')
                ->constrained('grade_finalizations')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->decimal('final_score', 5, 2);

            $table->timestamps();

            // Satu siswa hanya memiliki satu nilai akhir
            // untuk setiap proses finalisasi
            $table->unique(
                ['grade_finalization_id', 'student_id'],
                'student_semester_grades_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_semester_grades');
    }
};
