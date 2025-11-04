<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class KramaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // ---------------------------------------------------------------------
        // 1. NONAKTIFKAN FOREIGN KEY CHECKS
        // Ini diperlukan untuk menjalankan TRUNCATE pada tabel dengan Foreign Key.
        // ---------------------------------------------------------------------
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // ---------------------------------------------------------------------
        // 2. HAPUS DATA LAMA (TRUNCATE)
        // Urutan penghapusan harus dari tabel anak ke tabel induk.
        // ---------------------------------------------------------------------
        DB::table('pembayarans')->truncate();
        DB::table('tagihans')->truncate();
        DB::table('data_kramas')->truncate();
        
        // Hapus user jika Anda ingin mengulang seeding user
        DB::table('users')->truncate(); 

        // ---------------------------------------------------------------------
        // 3. SEEDING DATA USER (ADMIN)
        // ---------------------------------------------------------------------
        DB::table('users')->insert([
            'name' => 'Admin Desa',
            'email' => 'admin@desa.com',
            'password' => Hash::make('password'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        $adminId = 1;

        // ---------------------------------------------------------------------
        // 4. SEEDING DATA KRAMA & SKENARIO TAGIHAN
        // ---------------------------------------------------------------------

        // === SKENARIO 1: Krama Desa - Sudah Lunas ===
        $krama_id_1 = DB::table('data_kramas')->insertGetId([
            'nama' => 'I Wayan Sudiarsa',
            'gender' => 'Laki-laki',
            'status' => 'krama desa',
            'nik' => '5101011234567890',
        ]);
        $tagihan_id_1 = DB::table('tagihans')->insertGetId([
            'krama_id' => $krama_id_1,
            'iuran' => 50000, 'dedosar' => 75000, 'peturunan' => 20000, // Total: 145000
            'tgl_terbit' => Carbon::now()->subMonths(2)->toDateString(),
            'created_by' => $adminId,
        ]);
        DB::table('pembayarans')->insert([
            'tagihan_id' => $tagihan_id_1,
            'jumlah' => 145000,
            'metode' => 'Tunai',
            'keterangan' => 'selesai',
            'payment_by' => $adminId,
        ]);

        // === SKENARIO 2: Krama Tamyu - BELUM LUNAS (Untuk Tes Checkout) ===
        $krama_id_2 = DB::table('data_kramas')->insertGetId([
            'nama' => 'Ni Luh Putu Anggreni',
            'gender' => 'Perempuan',
            'status' => 'krama tamyu',
            'nik' => '5101011234567891',
        ]);
        DB::table('tagihans')->insertGetId([
            'krama_id' => $krama_id_2,
            'iuran' => 30000, 'dedosar' => 50000, 'peturunan' => 10000, // Total: 90000
            'tgl_terbit' => Carbon::now()->subMonth()->toDateString(),
            'created_by' => $adminId,
        ]);


        // === SKENARIO 3: Krama Tamyu - BELUM LUNAS (Jumlah Besar) ===
        $krama_id_3 = DB::table('data_kramas')->insertGetId([
            'nama' => 'I Ketut Raka',
            'gender' => 'Laki-laki',
            'status' => 'krama tamyu',
            'nik' => '5101011234567892',
        ]);
        DB::table('tagihans')->insertGetId([
            'krama_id' => $krama_id_3,
            'iuran' => 100000, 'dedosar' => 0, 'peturunan' => 50000, // Total: 150000
            'tgl_terbit' => Carbon::create(2025, 7, 1)->toDateString(),
            'created_by' => $adminId,
        ]);

        // === SKENARIO 4: Krama Desa - BELUM LUNAS (Tagihan Terbaru) ===
        $krama_id_4 = DB::table('data_kramas')->insertGetId([
            'nama' => 'Luh Made Ayu Dewi',
            'gender' => 'Perempuan',
            'status' => 'krama desa',
            'nik' => '5101011234567893',
        ]);
        DB::table('tagihans')->insertGetId([
            'krama_id' => $krama_id_4,
            'iuran' => 45000, 'dedosar' => 60000, 'peturunan' => 25000, // Total: 130000
            'tgl_terbit' => Carbon::now()->toDateString(), 
            'created_by' => $adminId,
        ]);

        // === SKENARIO 5: Tamyu - Sudah Lunas (NIK Khusus) ===
        $krama_id_5 = DB::table('data_kramas')->insertGetId([
            'nama' => 'Mr. John Smith',
            'gender' => 'Laki-laki',
            'status' => 'tamyu',
            'nik' => '9999999999999999',
        ]);
        $tagihan_id_5 = DB::table('tagihans')->insertGetId([
            'krama_id' => $krama_id_5,
            'iuran' => 20000, 'dedosar' => 20000, 'peturunan' => 10000, // Total: 50000
            'tgl_terbit' => Carbon::now()->subWeeks(3)->toDateString(),
            'created_by' => $adminId,
        ]);
        DB::table('pembayarans')->insert([
            'tagihan_id' => $tagihan_id_5,
            'jumlah' => 50000,
            'metode' => 'Transfer Bank',
            'keterangan' => 'selesai',
            'payment_by' => $adminId,
        ]);

        // === SKENARIO 6: Krama Desa - Multi Tagihan (Satu Lunas, Satu Belum Lunas) ===
        $krama_id_6 = DB::table('data_kramas')->insertGetId([
            'nama' => 'Ni Wayan Sari',
            'gender' => 'Perempuan',
            'status' => 'krama desa',
            'nik' => '5101011234567895',
        ]);
        // Tagihan 1 (Lunas)
        $tagihan_id_6a = DB::table('tagihans')->insertGetId([
            'krama_id' => $krama_id_6,
            'iuran' => 25000, 'dedosar' => 30000, 'peturunan' => 15000, // Total: 70000
            'tgl_terbit' => Carbon::now()->subMonths(3)->toDateString(),
            'created_by' => $adminId,
        ]);
        DB::table('pembayarans')->insert([
            'tagihan_id' => $tagihan_id_6a,
            'jumlah' => 70000,
            'metode' => 'Tunai',
            'keterangan' => 'selesai',
            'payment_by' => $adminId,
        ]);
        // Tagihan 2 (BELUM LUNAS - Ini yang akan muncul di dashboard)
        DB::table('tagihans')->insertGetId([
            'krama_id' => $krama_id_6,
            'iuran' => 50000, 'dedosar' => 50000, 'peturunan' => 10000, // Total: 110000
            'tgl_terbit' => Carbon::now()->subMonths(1)->toDateString(),
            'created_by' => $adminId,
        ]);
        
        // ---------------------------------------------------------------------
        // 5. AKTIFKAN KEMBALI FOREIGN KEY CHECKS
        // ---------------------------------------------------------------------
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}