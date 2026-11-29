
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->string('class_name', 50)->unique();
            $table->string('grade', 20);
            $table->string('academic_year', 20);
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropUnique(['class_name']);
            $table->dropColumn([
                'class_name',
                'grade',
                'academic_year'
            ]);
        });
    }
};
