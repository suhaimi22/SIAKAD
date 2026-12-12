<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_class_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('class_id')
                ->constrained('classes')
                ->restrictOnDelete();

            $table->string('grade_level', 20);
            $table->string('academic_year', 20);

            $table->string('status', 20)->default('berlangsung');

            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();

            $table->timestamps();

            $table->index(
                ['student_id', 'academic_year'],
                'student_class_histories_student_year_index'
            );

            $table->index(
                ['class_id', 'status'],
                'student_class_histories_class_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_class_histories');
    }
};