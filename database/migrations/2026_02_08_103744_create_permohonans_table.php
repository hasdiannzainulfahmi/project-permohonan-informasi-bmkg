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
        Schema::create('permohonans', function (Blueprint $table) {
            $table->id('id_permohonan');

            $table->foreignId('id_user')
                  ->constrained('users', 'id_user')
                  ->onDelete('cascade');

            $table->foreignId('id_jenper')
                  ->constrained('jenpers', 'id_jenper')
                  ->onDelete('cascade');

            $table->foreignId('id_pembayaran')
                  ->nullable()
                  ->constrained('pembayarans', 'id_pembayaran')
                  ->onDelete('cascade');
            $table->string('nama','100');
            $table->string('no_hp',50);
            $table->string('instansi',100);
            $table->string('no_kk',50);
            $table->string('poto_ktp',150);
            $table->string('alamat',1000);

            // STATUS
            $table->enum('status',['pending','proses','selesai','ditolak'])->default('pending');

            // 🔥 TAMBAHAN WAKTU (REKOMENDASI TERBAIK)
            $table->timestamp('waktu_diajukan')->nullable();
            $table->timestamp('waktu_diproses')->nullable();
            $table->timestamp('waktu_selesai')->nullable();

            $table->string('surat_permohonan',150);
            $table->string('keterangan',250);
            $table->string('bukti_pembayaran',150)->nullable();

            $table->date('priode_mulai');
            $table->date('priode_sampai');

            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonans');
    }
};