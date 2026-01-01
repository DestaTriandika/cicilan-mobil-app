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
        Schema::create('bayar_cicilan', function (Blueprint $table) {
            $table->string('Kode_cicilan', 20)->primary();
            $table->string('Kode_kredit', 20);
            $table->date('Tgl_cicilan')->nullable();
            $table->integer('Jumlah_cicilan');
            $table->integer('Cicilan_ke')->default(0);
            $table->integer('Cicilan_sisa_ke')->nullable();
            $table->decimal('Cicilan_sisa_harga', 15, 2)->nullable();
            $table->unsignedBigInteger('ID_petugas')->nullable();
            $table->timestamps();

            $table->foreign('Kode_kredit')->references('Kode_kredit')->on('kredit')->onDelete('cascade');
            $table->foreign('ID_petugas')->references('id')->on('petugas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bayar_cicilan', function (Blueprint $table) {
            $table->dropForeign(['Kode_kredit']);
            $table->dropForeign(['ID_petugas']);
        });

        Schema::dropIfExists('bayar_cicilan');
    }
};
