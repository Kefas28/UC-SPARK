<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Ruang;
use App\Models\User;
use App\Models\Periode;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
          Schema::create('peminjaman_prasaranas', function (Blueprint $table) {
          $table->id();
          $table->string('kode')->unique();
          $table->date('tgl_peminjaman');
          $table->string('nama_peminjam');
          $table->string('nim');
          $table->string('semester');
          $table->string('prodi');
          $table->string('kontak');
          $table->foreignIdFor(Ruang::class)->constrained()->cascadeOnDelete();
          $table->text('keterangan_kegiatan');
          $table->time('waktu_peminjaman');
          $table->time('waktu_pengembalian');
          $table->enum('status_verifikasi', ['pending', 'disetujui', 'ditolak'])->nullable();
          $table->enum('status_peminjaman', ['pending', 'berlangsung', 'selesai'])->nullable();
        $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete(); // Link to the user
        $table->foreignIdFor(Periode::class)->constrained()->cascadeOnUpdate()->cascadeOnDelete();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_prasaranas');
    }
};
