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
        Schema::create('data_kramas', function (Blueprint $table) {
            // Primary Key: krama_id
            $table->id('krama_id'); 
            
            // Kolom Data Krama
            $table->string('nama', 150);
            $table->enum('gender', ['Laki-laki', 'Perempuan']);
            $table->enum('status', ['krama desa', 'krama tamyu', 'tamyu']);
            $table->string('nik', 16)->unique(); // NIK harus unik
            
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
        Schema::dropIfExists('data_kramas');
    }
};