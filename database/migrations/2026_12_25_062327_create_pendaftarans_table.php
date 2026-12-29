
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();

            // Nomor dan tahun pendaftaran
            $table->string('nomor_pendaftaran')->unique();
            $table->string('tahun_ajaran')->nullable();

            // Data calon siswa
            $table->string('nama_lengkap');
            $table->string('nik', 20)->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('asal_sekolah')->nullable();

            // Data orang tua
            $table->string('nama_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('no_hp_ortu', 20)->nullable();
            $table->string('email_ortu')->nullable();

            // Dokumen pendaftaran
            $table->string('dokumen_kk')->nullable();
            $table->string('dokumen_akta')->nullable();
            $table->string('pas_foto')->nullable();

            // Status seleksi
            $table->string('status')->default('menunggu');
            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
