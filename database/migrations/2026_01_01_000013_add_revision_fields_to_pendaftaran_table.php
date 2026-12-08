<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->string('tempat_lahir', 100)->default('Bogor')->after('nama_anak');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->default('Laki-laki')->after('tanggal_lahir');
            $table->string('jenjang', 60)->default('Kelompok A (TK A)')->after('id_kelas');
            $table->string('tahun_ajaran', 20)->default('2026/2027')->after('jenjang');
            $table->string('akta_kelahiran')->nullable()->after('alamat');
            $table->string('kartu_keluarga')->nullable()->after('akta_kelahiran');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'jenis_kelamin',
                'jenjang',
                'tahun_ajaran',
                'akta_kelahiran',
                'kartu_keluarga',
            ]);
        });
    }
};
