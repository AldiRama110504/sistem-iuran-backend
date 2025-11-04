<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DataKramaController;
use App\Http\Controllers\Api\PembayaranController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Middleware untuk endpoint yang memerlukan otentikasi (misalnya mendapatkan data user)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// =========================================================================
// API ENDPOINTS KHUSUS UNTUK KRAMA, TAGIHAN, & PEMBAYARAN
// =========================================================================

// Route untuk Data Krama (pencarian, detail)
// Hanya menyediakan endpoint: GET /api/kramas (index) dan GET /api/kramas/{krama} (show)
Route::apiResource('kramas', DataKramaController::class)->only(['index', 'show']);

// Route untuk Pembayaran (pencatatan pembayaran)
// Endpoint: POST /api/pembayaran
Route::post('pembayarans', [PembayaranController::class, 'store']);

// Route untuk otentikasi (Opsional, tapi harus ada jika menggunakan 'auth:sanctum' di atas)
// Contoh: Route::post('/login', [AuthController::class, 'login']);



