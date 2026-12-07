<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('grade_component_id')
                ->constrained('grade_components')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            // Nilai siswa, boleh kosong jika belum dinilai
            $table->decimal('score', 5, 2)->nullable();

            // pending, completed, not_submitted
            $table->string('status')->default('pending');

            $table->timestamps();

            // Satu siswa hanya memiliki satu nilai
            // untuk setiap komponen penilaian
            $table->unique(
                ['grade_component_id', 'student_id'],
                'grade_details_component_student_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_details');
    }
};
