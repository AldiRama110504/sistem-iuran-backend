<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataKrama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DataKramaController extends Controller
{
    /**
     * Menampilkan daftar semua Data Krama.
     * Dapat digunakan untuk pencarian krama oleh frontend.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = DataKrama::query();

        // Fitur pencarian berdasarkan nama atau NIK
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('nik', 'LIKE', "%{$search}%");
        }
        
        // Filter berdasarkan status
        if ($request->has('status') && in_array($request->status, ['krama desa', 'krama tamyu', 'tamyu'])) {
            $query->where('status', $request->status);
        }

        $kramas = $query->paginate(10); // Paginate untuk performa yang lebih baik

        return response()->json($kramas);
    }

    /**
     * Menyimpan Data Krama baru ke database (CREATE).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:150',
            'gender' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'status' => ['required', Rule::in(['krama desa', 'krama tamyu', 'tamyu'])],
            'nik' => 'required|string|max:16|unique:data_kramas,nik',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422); // Unprocessable Entity
        }

        // 2. Simpan Data
        $krama = DataKrama::create($request->all());

        return response()->json([
            'message' => 'Data Krama berhasil ditambahkan.',
            'data' => $krama
        ], 201); // Created
    }

    /**
     * Menampilkan detail Data Krama beserta Tagihan dan status Pembayarannya (READ).
     * Ini adalah endpoint utama untuk menampilkan ringkasan di frontend.
     *
     * @param  int  $id (krama_id)
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        // Load krama dengan semua tagihan dan status pembayarannya
        $krama = DataKrama::with([
                'tagihans.pembayaran' // Load pembayaran di bawah tagihan
            ])
            ->where('krama_id', $id)
            ->first();

        if (!$krama) {
            return response()->json(['message' => 'Data Krama tidak ditemukan.'], 404);
        }
        
        // Hitung ringkasan data
        $ringkasan_tagihan = $krama->tagihans->map(function ($tagihan) {
            $total_tagihan = $tagihan->iuran + $tagihan->dedosar + $tagihan->peturunan;
            $status_pembayaran = $tagihan->pembayaran 
                                 ? $tagihan->pembayaran->keterangan 
                                 : 'Belum Lunas';
                                 
            $jumlah_dibayar = $tagihan->pembayaran ? $tagihan->pembayaran->jumlah : 0;
            
            return [
                'tagihan_id' => $tagihan->tagihan_id,
                'jenis_iuran' => [
                    'iuran' => $tagihan->iuran,
                    'dedosar' => $tagihan->dedosar,
                    'peturunan' => $tagihan->peturunan,
                ],
                'total_tagihan' => $total_tagihan,
                'tgl_terbit' => $tagihan->tgl_terbit,
                'status' => $status_pembayaran,
                'jumlah_dibayar' => $jumlah_dibayar,
            ];
        });
        
        // Hitung Total Akumulasi (untuk ditampilkan di dashboard)
        $total_akumulasi_tagihan = $ringkasan_tagihan->sum('total_tagihan');
        $total_akumulasi_dibayar = $ringkasan_tagihan->sum('jumlah_dibayar');


        return response()->json([
            'krama_id' => $krama->krama_id,
            'nama' => $krama->nama,
            'status_krama' => $krama->status,
            'ringkasan_tagihan' => $ringkasan_tagihan,
            'akumulasi_tagihan' => $total_akumulasi_tagihan,
            'akumulasi_dibayar' => $total_akumulasi_dibayar,
            'sisa_tagihan' => $total_akumulasi_tagihan - $total_akumulasi_dibayar,
        ]);
    }

    /**
     * Memperbarui Data Krama yang sudah ada (UPDATE).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id (krama_id)
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $krama = DataKrama::where('krama_id', $id)->first();
        if (!$krama) {
            return response()->json(['message' => 'Data Krama tidak ditemukan.'], 404);
        }

        // 1. Validasi Input (NIK harus unik kecuali untuk dirinya sendiri)
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:150',
            'gender' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'status' => ['required', Rule::in(['krama desa', 'krama tamyu', 'tamyu'])],
            'nik' => ['required', 'string', 'max:16', Rule::unique('data_kramas', 'nik')->ignore($krama->krama_id, 'krama_id')],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        
        // 2. Update Data
        $krama->update($request->all());

        return response()->json([
            'message' => 'Data Krama berhasil diperbarui.',
            'data' => $krama
        ]);
    }

    /**
     * Menghapus Data Krama (DELETE).
     *
     * @param  int  $id (krama_id)
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $krama = DataKrama::where('krama_id', $id)->first();
        if (!$krama) {
            return response()->json(['message' => 'Data Krama tidak ditemukan.'], 404);
        }

        // Karena kita menggunakan onDelete('cascade') di migration,
        // semua tagihan dan pembayaran yang terkait akan ikut terhapus.
        $krama->delete();

        return response()->json(['message' => 'Data Krama berhasil dihapus.']);
    }
}