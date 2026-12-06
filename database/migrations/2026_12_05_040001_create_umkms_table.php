<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tempat');
            $table->string('jenis_umkm', 100);
            $table->text('alamat');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('foto_path')->nullable();
            $table->timestamps();
            $table->index('jenis_umkm');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
