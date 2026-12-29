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
    Schema::create('prestasis', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('slug')->unique();
        $table->string('nama_siswa');
        $table->string('kelas')->nullable();
        $table->string('nama_lomba');
        $table->string('tingkat');
        $table->string('juara');
        $table->year('tahun');
        $table->text('deskripsi')->nullable();
        $table->string('gambar')->nullable();
        $table->boolean('status')->default(false);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
