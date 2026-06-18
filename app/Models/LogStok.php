<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogStok extends Model
{
    use HasFactory;

    protected $table = 'log_stok';

    // Primary key sesuai database
    protected $primaryKey = 'id';

    // Gunakan created_at & updated_at
    public $timestamps = true;

    protected $fillable = [
        'barang_id',
        'jumlah',
        'tipe',
        'keterangan',
    ];

    /**
     * Relasi ke tabel barang
     */
    public function barang()
  
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id');
    }
}