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
        Schema::create('kredit', function (Blueprint $table) {
            $table->string('Kode_kredit', 20)->primary();
            $table->string('KTP', 20);
            $table->string('Kode_paket', 20);
            $table->date('Tgl_kredit')->nullable();
            $table->string('Fotokopi_KTP', 255)->nullable();
            $table->string('Fotokopi_KK', 255)->nullable();
            $table->string('Fotokopi_slip_gaji', 255)->nullable();
            $table->unsignedBigInteger('ID_petugas')->nullable();
            $table->timestamps();

            // foreign keys
            $table->foreign('KTP')->references('KTP')->on('pembeli')->onDelete('cascade');
            $table->foreign('Kode_paket')->references('Kode_paket')->on('paket_kredit')->onDelete('cascade');
            $table->foreign('ID_petugas')->references('id')->on('petugas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kredit', function (Blueprint $table) {
            $table->dropForeign(['KTP']);
            $table->dropForeign(['Kode_paket']);
            $table->dropForeign(['Kode_mobil']);
            $table->dropForeign(['ID_petugas']);
        });

        Schema::dropIfExists('kredit');
    }
};
