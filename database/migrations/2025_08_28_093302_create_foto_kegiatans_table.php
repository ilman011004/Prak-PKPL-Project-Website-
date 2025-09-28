<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->string('image'); // path gambar
            $table->string('caption')->nullable(); // keterangan foto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_kegiatans');
    }
};
