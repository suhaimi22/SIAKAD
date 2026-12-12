<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_otps', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('code_hash');                       // kode disimpan dalam bentuk hash
            $table->unsignedTinyInteger('attempts')->default(0); // jumlah percobaan salah
            $table->timestamp('expires_at');                   // batas berlaku kode
            $table->timestamp('verified_at')->nullable();      // terisi setelah kode benar
            $table->timestamp('last_sent_at')->nullable();     // untuk jeda kirim ulang
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_otps');
    }
};