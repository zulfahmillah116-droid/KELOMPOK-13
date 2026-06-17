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

                // FIX: Menghapus 'created_at' dan 'updated_at' dari tabel log_stok
                DB::table('log_stok')->insert([
                    'barang_id' => $model->barang_id,
                    'user_id' => $model->user_id ?? Auth::id() ?? 1,
                    'tipe_transaksi' => 'KELUAR',
                    'jumlah' => $model->jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'tanggal' => $model->tanggal ?? now()->toDateString(),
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
                $stokDiff = $model->jumlah - $original['jumlah'];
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
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
