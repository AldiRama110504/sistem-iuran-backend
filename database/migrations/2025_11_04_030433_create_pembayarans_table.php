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
        Schema::create('pembayarans', function (Blueprint $table) {
            // Primary Key
            $table->id('pembayaran_id'); 

            // Foreign Key ke Tagihan
            // Merujuk ke tabel 'tagihans' kolom 'tagihan_id'
            $table->foreignId('tagihan_id')
                  ->constrained('tagihans', 'tagihan_id')
                  ->onDelete('cascade'); // Jika Tagihan dihapus, data Pembayaran terkait ikut terhapus

            // Kolom Data Pembayaran
            $table->integer('jumlah');
            $table->string('metode', 50); // Contoh: 'Tunai', 'Transfer', 'QRIS'
            $table->enum('keterangan', ['selesai', 'tertunda'])->default('tertunda');
            
            // Foreign Key ke User yang melakukan pencatatan pembayaran
            // Merujuk ke tabel 'users' kolom 'id'
            $table->foreignId('payment_by')
                  ->constrained('users') 
                  ->onDelete('restrict'); // Mencegah User pencatat dihapus jika masih ada catatan pembayaran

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
        Schema::dropIfExists('pembayarans');
    }
};