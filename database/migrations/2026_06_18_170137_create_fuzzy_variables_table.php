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
        Schema::create('fuzzy_variables', function (Blueprint $table) {
            $table->id();
            $table->string('nama_variabel', 50); // e.g., 'Penjualan', 'Stok', 'Pengadaan'
            $table->string('himpunan', 50); // e.g., 'Turun', 'Naik', 'Sedikit', 'Banyak', 'Berkurang', 'Bertambah'
            $table->integer('batas_bawah');
            $table->integer('batas_atas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuzzy_variables');
    }
};
