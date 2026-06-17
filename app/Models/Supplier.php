<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_supplier',
        'alamat',
        'telepon',
        'email',
    ];

    protected $table = 'supplier';
    protected $primaryKey = 'supplier_id';

    public function barang()
    {
        return $this->hasMany(Barang::class);
    }
}
