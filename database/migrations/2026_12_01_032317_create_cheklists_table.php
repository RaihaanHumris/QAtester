<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cheklists', function (Blueprint $table) {
            $table->id();
            $table->string('fitur');
            $table->text('deskripsi')->nullable();
            $table->string('implementator')->nullable();
            $table->enum('status', ['belum', 'selesai'])->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cheklists');
    }
};
