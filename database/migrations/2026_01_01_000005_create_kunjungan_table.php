<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id('id_kunjungan');
            $table->foreignId('id_pendaftaran')->nullable()->constrained('pendaftaran', 'id_pendaftaran')->nullOnDelete();
            $table->foreignId('id_admin')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->date('tanggal_kunjungan');
            $table->time('jam_kunjungan');
            $table->enum('status_kunjungan', ['Dijadwalkan', 'Selesai', 'Dibatalkan', 'Menunggu'])->default('Dijadwalkan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
