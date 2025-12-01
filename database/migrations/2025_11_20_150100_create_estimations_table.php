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
        Schema::create('estimations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('jenis_kain');
            $table->string('ukuran_kain');
            $table->string('kerumitan');
            $table->integer('jumlah_warna');
            $table->string('jenis_pewarna');
            $table->integer('lama_pengerjaan'); // in days
            $table->string('reputasi_pengrajin');
            $table->string('kondisi_pasar');
            $table->decimal('harga_rule', 15, 2);
            $table->string('kategori_fuzzy');
            $table->decimal('harga_final', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estimations');
    }
};