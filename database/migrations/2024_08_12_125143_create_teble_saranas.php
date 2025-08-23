<?php

use App\Models\Gedung;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Ruang;
use App\Models\JenisSarana;
use App\Models\Kampus;
use App\Models\KategoriSarana;
use App\Models\Periode;
use App\Models\Semester;
use App\Models\TahunAkademik;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('saranas', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->foreignIdFor(Ruang::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(JenisSarana::class)->nullable()->constrained()->cascadeOnDelete();
            $table->string('merk_tipe_detil');
            $table->integer('jumlah');
            $table->string('satuan');
            $table->date('tanggal_perolehan')->nullable(); // Added column for acquisition date, nullable
            $table->string('kondisi');
            $table->string('img')->nullable(); // Added column for image, nullable
            $table->string('qr_code')->nullable();
            $table->foreignIdFor(Periode::class)->nullable()->constrained()->nullOnDelete();
            $table->enum('status_kondisi', ['baik', 'rusak', 'hilang', 'tidak digunakan'])->default('baik');
            $table->enum('status_mahasiswa', ['bisa dipakai', 'pending', 'tidak bisa dipakai'])->default('bisa dipakai');
            $table->enum('status_dosen', ['bisa dipakai', 'pending', 'tidak bisa dipakai'])->default('bisa dipakai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('saranas');
    }
};
