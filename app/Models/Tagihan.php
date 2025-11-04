<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $primaryKey = 'tagihan_id';
    protected $guarded = []; 
    
    // Relasi One-to-One atau One-to-Many ke Pembayaran
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'tagihan_id', 'tagihan_id');
    }

    // Relasi Many-to-One ke DataKrama
    public function krama()
    {
        return $this->belongsTo(DataKrama::class, 'krama_id', 'krama_id');
    }
    
    // Relasi Many-to-One ke User (created_by)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}