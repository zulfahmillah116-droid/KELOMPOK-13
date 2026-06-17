<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    protected $table = 'kategori';
    protected $primaryKey = 'kategori_id';

    public function barang()
    {
        return $this->belongsToMany(
            Barang::class,
            'barang_kategori',
            'kategori_id',
            'barang_id',
            'kategori_id',
            'barang_id'
        );
    }
}
