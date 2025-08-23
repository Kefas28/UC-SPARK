<?php

use App\Models\Inventarisir;
use App\Models\Sarana;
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
        Schema::create('hilangs', function (Blueprint $table) {
        $table->id();
        $table->foreignIdFor(Sarana::class)->constrained()->cascadeOnUpdate()->cascadeOnDelete(); // Barang yang hilang
        $table->foreignIdFor(Inventarisir::class)->constrained()->cascadeOnUpdate()->cascadeOnDelete(); // Inventaris
        $table->date('tanggal_hilang'); // Tanggal kehilangan
        $table->string('keterangan')->nullable(); // Keterangan tambahan
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hilangs');
    }
};
