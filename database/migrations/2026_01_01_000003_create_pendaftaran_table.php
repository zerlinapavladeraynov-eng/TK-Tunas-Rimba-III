<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id('id_pendaftaran');
            $table->string('kode_pendaftaran', 40)->unique();
            $table->foreignId('id_user')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas')->restrictOnDelete();
            $table->string('nama_anak');
            $table->date('tanggal_lahir');
            $table->string('nama_orang_tua');
            $table->string('no_whatsapp', 30);
            $table->text('alamat');
            $table->string('foto_anak')->nullable();
            $table->enum('status_pendaftaran', ['Menunggu', 'Diterima', 'Ditolak'])->default('Menunggu');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('id_admin')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->string('kode_verifikasi', 32)->nullable();
            $table->timestamp('kode_verifikasi_expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
