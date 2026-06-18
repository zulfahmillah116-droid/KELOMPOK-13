<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\User;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluar';
    protected $primaryKey = 'keluar_id';

    protected $fillable = [
        'barang_id',
        'user_id',
        'tanggal',
        'jumlah',
    ];

    protected static function booted()
    {
        static::created(function (BarangKeluar $model) {
            $barang = $model->barang;
            if ($barang) {
                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum - $model->jumlah;

                // PERBAIKAN: Menyesuaikan parameter kolom insert agar 100% cocok dengan tabel log_stok Anda
                DB::table('log_stok')->insert([
                    'barang_id'  => $model->barang_id,
                    'jumlah'     => $model->jumlah,
                    'tipe'       => 'keluar',
                    'keterangan' => "Barang Keluar otomatis via sistem sebesar {$model->jumlah}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $barang->stok = $stokSesudah;
                $barang->save();
            }
        });

        static::updated(function (BarangKeluar $model) {
            $original = $model->getOriginal();
            $barang = $model->barang;

            if ($barang) {
                $stokSebelum = $barang->stok;
                $stokDiff = $model->jumlah - ($original['jumlah'] ?? 0);
                $stokSesudah = $stokSebelum - $stokDiff;

                $barang->stok = $stokSesudah;
                $barang->save();
            }
        });

        static::deleted(function (BarangKeluar $model) {
            $barang = $model->barang;
            if ($barang) {
                $barang->stok += $model->jumlah;
                $barang->save();
            }
        });
    }

    public function barang()
    {
        // PERBAIKAN: Menyamakan foreign key dan owner key secara spesifik ke 'barang_id'
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
