<?php

use App\Models\Kampus;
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
        Schema::create('gedungs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Kampus::class)->constrained()->cascadeOnUpdate();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('lokasi');
            $table->integer('lantai');
            $table->string('gambar')->nullable();
                   $table->enum('status_kondisi', ['baik', 'maintenance', 'tidak baik'])->default('baik');
                   $table->enum('status_mahasiswa', ['bisa dipakai', 'pending', 'tidak bisa dipakai'])->default('bisa dipakai');
                   $table->enum('status_dosen', ['bisa dipakai', 'pending', 'tidak bisa dipakai'])->default('bisa dipakai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gedungs');
    }
};
