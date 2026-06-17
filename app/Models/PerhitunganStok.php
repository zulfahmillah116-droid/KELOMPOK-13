<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerhitunganStok extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'perhitungan_stok';
    protected $primaryKey = 'perhitungan_id';

    protected $fillable = [
        'barang_id',
        'rata_penjualan',
        'safety_stock',
        'reorder_point',
        'tanggal_hitung',
    ];

    protected $casts = [
        'tanggal_hitung' => 'datetime',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
