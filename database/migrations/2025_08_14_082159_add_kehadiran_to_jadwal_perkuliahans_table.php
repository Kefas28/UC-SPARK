<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jadwal_perkuliahans', function (Blueprint $table) {
            $table->enum('kehadiran_dosen', ['hadir', 'tidak_hadir'])->nullable()->after('periode_id');
            $table->text('alasan_tidak_hadir')->nullable()->after('kehadiran_dosen');
        });
    }

    public function down()
    {
        Schema::table('jadwal_perkuliahans', function (Blueprint $table) {
            $table->dropColumn(['kehadiran_dosen', 'alasan_tidak_hadir']);
        });
    }
};
