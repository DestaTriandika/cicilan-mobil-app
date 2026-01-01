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
        Schema::create('beli_cash', function (Blueprint $table) {
            $table->string('Kode_cash', 20)->primary();
            $table->string('KTP', 20);
            $table->string('Kode_mobil', 20);
            $table->date('Cash_tgl')->nullable();
            $table->decimal('Cash_bayar', 15, 2)->default(0);
            $table->unsignedBigInteger('ID_petugas')->nullable();
            $table->timestamps();

            $table->foreign('KTP')->references('KTP')->on('pembeli')->onDelete('cascade');
            $table->foreign('Kode_mobil')->references('Kode_mobil')->on('mobil')->onDelete('cascade');
            $table->foreign('ID_petugas')->references('id')->on('petugas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beli_cash', function (Blueprint $table) {
            $table->dropForeign(['KTP']);
            $table->dropForeign(['Kode_mobil']);
            $table->dropForeign(['ID_petugas']);
        });

        Schema::dropIfExists('beli_cash');
    }
};
