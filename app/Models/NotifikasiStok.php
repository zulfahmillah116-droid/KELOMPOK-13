<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotifikasiStok extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'notifikasi_stok';
    protected $primaryKey = 'notif_id';


    protected $fillable = [
        'barang_id',
        'pesan',
        'status_baca',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
