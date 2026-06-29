<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('kategori', 50)->nullable()->after('nama_barang');
            $table->integer('harga')->default(0)->after('kategori');
            $table->string('satuan', 20)->default('pcs')->after('harga');
            $table->string('gambar')->nullable()->after('stok_sekarang');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'harga', 'satuan', 'gambar']);
        });
    }
};
