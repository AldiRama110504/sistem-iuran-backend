<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $primaryKey = 'pembayaran_id';
    protected $guarded = []; 

    // Relasi Many-to-One ke Tagihan
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'tagihan_id', 'tagihan_id');
    }
    
    // Relasi Many-to-One ke User (payment_by)
    public function payer()
    {
        return $this->belongsTo(User::class, 'payment_by');
    }
}