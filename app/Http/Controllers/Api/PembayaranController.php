<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi pembayaran (READ - Index).
     * Dapat digunakan untuk rekapitulasi atau laporan.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Tampilkan daftar pembayaran, beserta detail tagihan dan krama
        $pembayarans = Pembayaran::with(['tagihan.krama', 'payer'])
                                 ->latest() // Urutkan dari yang terbaru
                                 ->paginate(15);
        
        return response()->json($pembayarans);
    }

    /**
     * Mencatat transaksi pembayaran baru (CREATE).
     * Ini adalah endpoint utama untuk proses "Konfirmasi & Checkout" dari frontend.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'tagihan_id' => 'required|exists:tagihans,tagihan_id',
            'jumlah' => 'required|numeric|min:1',
            'metode' => 'required|string|max:50',
            'keterangan' => ['nullable', Rule::in(['selesai', 'tertunda'])],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422); // Unprocessable Entity
        }

        // 2. Ambil Tagihan dan Lakukan Pengecekan
        $tagihan = Tagihan::findOrFail($request->tagihan_id);
        
        // Cek total tagihan yang seharusnya
        $total_tagihan_seharusnya = $tagihan->iuran + $tagihan->dedosar + $tagihan->peturunan;

        if ($request->jumlah < $total_tagihan_seharusnya) {
            // Jika pembayaran kurang dari total tagihan
             return response()->json([
                 'message' => 'Pembayaran kurang dari total tagihan seharusnya.', 
                 'total_seharusnya' => $total_tagihan_seharusnya
            ], 400);
        }
        
        // Cek apakah tagihan sudah lunas (sudah memiliki record di tabel pembayaran)
        if ($tagihan->pembayaran()->exists()) {
             return response()->json(['message' => 'Tagihan ini sudah **lunas** dan tercatat.'], 400);
        }
        
        // 3. Simpan Data Pembayaran
        $pembayaran = Pembayaran::create([
            'tagihan_id' => $tagihan->tagihan_id,
            'jumlah' => $request->jumlah,
            'metode' => $request->metode,
            'keterangan' => $request->input('keterangan', 'selesai'), // Default: 'selesai' jika tidak disebutkan
            
            // Asumsi: Kita menggunakan user yang sedang login. 
            // Jika belum implementasi Auth, ganti dengan ID default (misal: 1)
            'payment_by' => Auth::check() ? Auth::id() : 1, 
        ]);

        return response()->json([
            'message' => 'Pembayaran iuran Krama Desa berhasil dicatat.', 
            'data' => $pembayaran
        ], 201); // Created
    }

    /**
     * Menampilkan detail satu transaksi pembayaran (READ - Show).
     *
     * @param  int  $id (pembayaran_id)
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $pembayaran = Pembayaran::with(['tagihan.krama', 'payer'])
                                ->where('pembayaran_id', $id)
                                ->first();

        if (!$pembayaran) {
            return response()->json(['message' => 'Data Pembayaran tidak ditemukan.'], 404);
        }

        return response()->json($pembayaran);
    }

    /**
     * Memperbarui status Pembayaran (UPDATE).
     * Biasanya hanya untuk mengubah status dari 'tertunda' ke 'selesai'.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id (pembayaran_id)
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $pembayaran = Pembayaran::where('pembayaran_id', $id)->first();
        if (!$pembayaran) {
            return response()->json(['message' => 'Data Pembayaran tidak ditemukan.'], 404);
        }

        // Validasi hanya untuk status dan keterangan
        $validator = Validator::make($request->all(), [
            'keterangan' => ['required', Rule::in(['selesai', 'tertunda'])],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        
        // Update Data
        $pembayaran->update([
            'keterangan' => $request->keterangan,
            // Anda bisa tambahkan logic untuk mencatat user yang melakukan update jika diperlukan
        ]);

        return response()->json([
            'message' => 'Status Pembayaran berhasil diperbarui.',
            'data' => $pembayaran
        ]);
    }

    /**
     * Menghapus record Pembayaran (DELETE).
     *
     * @param  int  $id (pembayaran_id)
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $pembayaran = Pembayaran::where('pembayaran_id', $id)->first();
        if (!$pembayaran) {
            return response()->json(['message' => 'Data Pembayaran tidak ditemukan.'], 404);
        }

        $pembayaran->delete();

        return response()->json(['message' => 'Data Pembayaran berhasil dihapus.']);
    }
}