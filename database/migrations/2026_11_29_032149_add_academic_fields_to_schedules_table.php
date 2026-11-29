
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->foreignId('class_id')
                  ->constrained('classes')
                  ->restrictOnDelete();

            $table->foreignId('subject_id')
                  ->constrained('subjects')
                  ->restrictOnDelete();

            $table->foreignId('teacher_id')
                  ->constrained('teachers')
                  ->restrictOnDelete();

            $table->string('day', 10);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['teacher_id']);
            $table->dropForeign(['subject_id']);
            $table->dropForeign(['class_id']);

            $table->dropColumn([
                'class_id',
                'subject_id',
                'teacher_id',
                'day',
                'start_time',
                'end_time',
                'room'
            ]);
        });
    }
};
