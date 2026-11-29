
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('nis', 30)->unique();
            $table->string('name', 100);
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();

            $table->foreignId('class_id')
                  ->constrained('classes')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
            $table->dropUnique(['nis']);

            $table->dropColumn([
                'nis',
                'name',
                'gender',
                'birth_date',
                'address',
                'class_id'
            ]);
        });
    }
};
