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
        Schema::create('mobil', function (Blueprint $table) {
            $table->string('Kode_mobil', 20)->primary();
            $table->string('Merk', 50)->nullable();
            $table->string('Type', 50)->nullable();
            $table->string('Warna', 30)->nullable();
            $table->decimal('Harga_mobil', 15, 2)->default(0);
            $table->string('Gambar', 255)->nullable();
            $table->enum('status', ['tersedia','terjual'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};
