<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tagihans', function (Blueprint $table) {
            // Primary Key
            $table->id('tagihan_id'); 

            // Foreign Key ke DataKrama
            // Menggunakan 'krama_id' sebagai kolom FK yang merujuk ke tabel 'data_kramas'
            $table->foreignId('krama_id')
                  ->constrained('data_kramas', 'krama_id') // Referensi ke tabel 'data_kramas' kolom 'krama_id'
                  ->onDelete('cascade'); // Jika Krama dihapus, Tagihan ikut terhapus

            // Kolom Jumlah Tagihan
            $table->integer('iuran')->default(0);      // Iuran Pokok
            $table->integer('dedosar')->default(0);    // Dana Pembangunan
            $table->integer('peturunan')->default(0);  // Kas Sosial
            $table->date('tgl_terbit');

            // Foreign Key ke User yang membuat tagihan
            // Asumsi tabel 'users' ada dan memiliki PK 'id'
            $table->foreignId('created_by')
                  ->constrained('users') // Default: merujuk ke tabel 'users' kolom 'id'
                  ->onDelete('restrict'); // Mencegah User pembuat tagihan dihapus jika masih ada tagihan

            // Kolom Laravel Bawaan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tagihans');
    }
};