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
        Schema::create('paket_kredit', function (Blueprint $table) {
            $table->string('Kode_paket', 20)->primary();
            $table->string('Kode_mobil', 20);
            $table->decimal('Uang_muka', 15, 2)->default(0);
            $table->integer('Paket_jumlah_cicilan')->default(0);
            $table->decimal('Bunga', 5, 2)->default(0); // persen
            $table->decimal('Nilai_cicilan', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('Kode_mobil')->references('Kode_mobil')->on('mobil')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_kredit');
    }
};
