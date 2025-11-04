<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKrama extends Model
{
    use HasFactory;

    protected $primaryKey = 'krama_id';
    
    // Matikan fitur guard untuk kemudahan development
    protected $guarded = []; 

    public function tagihans()
    {
        return $this->hasMany(Tagihan::class, 'krama_id', 'krama_id');
    }
}