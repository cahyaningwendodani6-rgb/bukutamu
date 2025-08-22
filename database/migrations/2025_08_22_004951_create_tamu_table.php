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
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 128);
            $table->string('telp', 16)->nullable();
            $table->string('email', 128)->nullable();
            $table->text('alamat')->nullable();
            $table->string('asal_instansi', 128)->nullable();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade');
            $table->longText('keperluan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamu');
    }
};
