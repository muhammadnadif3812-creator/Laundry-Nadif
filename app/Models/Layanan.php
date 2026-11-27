<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Layanan extends Model
{
    use HasFactory;
    
    protected $table = 'layanans';
    protected $guarded = ['id'];
    protected $fillable = [
        'nama_layanan',
        'price',
        'jenis_layanan',
        'image',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
