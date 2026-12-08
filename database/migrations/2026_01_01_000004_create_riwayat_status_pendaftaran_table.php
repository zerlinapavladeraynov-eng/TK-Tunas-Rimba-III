<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status_pendaftaran', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->foreignId('id_pendaftaran')->constrained('pendaftaran', 'id_pendaftaran')->cascadeOnDelete();
            $table->foreignId('id_admin')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->string('status_sebelumnya', 30);
            $table->string('status_baru', 30);
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_pendaftaran');
    }
};
