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
        Schema::create('informasis', function (Blueprint $table) {
            $table->id('id_informasi');
            $table->foreignId('id_jenper');
            $table->foreign('id_jenper')->references('id_jenper')->on('jenpers')->onDelete('cascade');
            $table->string('nama_informasi', 1000);
            $table->string('satuan', 1000);
            $table->string('tarif',1000);
         
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informasis');
    }
};
