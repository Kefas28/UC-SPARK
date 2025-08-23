<?php

use App\Models\Periode;
use App\Models\Ruang;
use App\Models\Sarana;
use App\Models\Semester;
use App\Models\TahunAkademik;
use App\Models\User;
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
       Schema::create('inventarisirs', function (Blueprint $table) {
       $table->id();
       $table->foreignIdFor(User::class)->constrained()->cascadeOnUpdate(); // RTK yang melakukan cek
       $table->foreignIdFor(Ruang::class)->constrained()->cascadeOnUpdate(); // Ruangan yang diperiksa
       $table->foreignIdFor(Sarana::class)->constrained()->cascadeOnUpdate(); // Sarana yang diperiksa
       $table->date('tanggal_pemeriksaan'); // Tanggal pemeriksaan
        $table->enum('status_kondisi', ['baik', 'rusak', 'hilang', 'tidak digunakan'])->default('baik');
       $table->string('catatan')->nullable(); // Catatan tambahan
       $table->foreignIdFor(Periode::class)->nullable()->constrained()->nullOnDelete();
       $table->timestamps();
       });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarisirs');
    }
};
