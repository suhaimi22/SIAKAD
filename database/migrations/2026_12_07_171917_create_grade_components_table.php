<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_components', function (Blueprint $table) {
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

            $table->string('name');
            $table->string('type'); // tugas, uts, uas
            $table->decimal('weight', 5, 2);

            $table->string('semester');
            $table->string('academic_year');

            $table->timestamps();

            $table->index([
                'class_id',
                'subject_id',
                'semester',
                'academic_year'
            ], 'grade_components_scope_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_components');
    }
};
