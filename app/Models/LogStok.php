<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogStok extends Model
{
    protected $table      = 'log_stok';
    protected $primaryKey = 'log_id';
    public $timestamps    = false;

    protected $fillable = [
        'barang_id',
        'user_id',
        'tipe_transaksi',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'tanggal',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
