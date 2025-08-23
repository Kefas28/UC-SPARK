<?php

use App\Models\Inventarisir;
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
        Schema::create('perbaikans', function (Blueprint $table) {
        $table->id();
        $table->foreignIdFor(Ruang::class)->constrained()->cascadeOnUpdate(); // Sarana yang diperbaiki
        $table->foreignIdFor(Inventarisir::class)->constrained()->cascadeOnUpdate()->cascadeOnDelete();
        $table->foreignIdFor(Sarana::class)->constrained()->cascadeOnUpdate(); // Sarana yang diperbaiki
        $table->foreignIdFor(User::class)->constrained()->cascadeOnUpdate(); // RTK yang melaporkan
        $table->date('tanggal_rusak')->nullable(); // Tanggal mulai perbaikan
        $table->date('tanggal_mulai')->nullable(); // Tanggal mulai perbaikan
        $table->date('tanggal_selesai')->nullable(); // Tanggal selesai perbaikan
        $table->string('vendor')->nullable(); // Vendor yang menangani perbaikan
        $table->text('catatan')->nullable(); // Catatan perbaikan
        $table->enum('status', ['proses', 'selesai', 'tidak dapat diperbaiki'])->default('proses');
        $table->foreignIdFor(Periode::class)->nullable()->constrained()->nullOnDelete();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbaikans');
    }
};
