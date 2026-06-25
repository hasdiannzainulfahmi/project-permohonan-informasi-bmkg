<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('permohonan_informasi', function (Blueprint $table) {
        $table->id();

        $table->foreignId('id_permohonan')
              ->constrained('permohonans', 'id_permohonan')
              ->cascadeOnDelete();

        $table->foreignId('id_informasi')
              ->constrained('informasis', 'id_informasi')
              ->cascadeOnDelete();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('permohonan_informasi');
}

};
