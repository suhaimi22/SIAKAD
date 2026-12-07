<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_finalizations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_id')
                ->constrained('classes')
                ->cascadeOnDelete();

            $table->foreignId('teacher_id')
                ->constrained('teachers')
                ->cascadeOnDelete();

            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->cascadeOnDelete();

            $table->string('semester');
            $table->string('academic_year');

            // Status finalisasi
            $table->string('status')->default('draft');

            // Waktu ketika guru melakukan finalisasi
            $table->timestamp('finalized_at')->nullable();

            $table->timestamps();

            // Satu finalisasi untuk satu kelas,
            // mata pelajaran, semester, dan tahun ajaran
            $table->unique([
                'class_id',
                'subject_id',
                'semester',
                'academic_year'
            ], 'grade_finalizations_scope_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_finalizations');
    }
};
