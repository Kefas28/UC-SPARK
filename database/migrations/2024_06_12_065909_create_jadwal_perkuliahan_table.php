<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Ruang;
use App\Models\Periode;
use App\Models\User;

return new class extends Migration
{
/**
* Run the migrations.
*
* @return void
*/
public function up()
{
Schema::create('jadwal_perkuliahans', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('mata_kuliah');
            $table->string('dosen');
            $table->string('kelas');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->date('tanggal');
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Ruang::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Periode::class)->constrained()->cascadeOnUpdate()->cascadeOnDelete();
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
Schema::dropIfExists('jadwal_perkuliahans');
}
};
