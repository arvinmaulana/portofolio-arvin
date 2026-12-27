<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pesan pribadi dari form "Get in touch"
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 60);
            $table->string('email');
            $table->string('pesan', 500);
            $table->timestamps();
        });

        // Komentar yang tampil di halaman
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 60);
            $table->string('isi', 500);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('comments');
    }
};