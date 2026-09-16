<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id('id_template'); // Primary Key
            $table->string('nama_dokumen'); // Nama dokumen, misal: "Template Surat Permohonan"
            $table->string('file_pdf'); // Menyimpan nama file berkas, misal: "template_171890.pdf"
            $table->string('ukuran_file', 20); // Menyimpan informasi ukuran berkas, misal: "1.2 MB"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};