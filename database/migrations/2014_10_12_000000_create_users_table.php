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
        Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->integer('nip')->unique()->nullable();
        $table->integer('nim')->unique()->nullable();
        $table->integer('nidn')->unique()->nullable();
        $table->string('name')->unique();
        $table->enum('role', ['admin', 'dosen', 'mahasiswa', 'baak', 'staf']);
        $table->string('password');
        $table->enum('status', ['active', 'pending', 'inactive'])->default('pending'); // New status column
        $table->rememberToken();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
