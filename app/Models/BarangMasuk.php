<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\User;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';
    protected $primaryKey = 'masuk_id';

    protected $fillable = [
        'barang_id',
        'user_id',
        'tanggal',
        'jumlah',
    ];

    protected static function booted()
    {
        static::created(function (BarangMasuk $model) {
            $barang = $model->barang;
            if ($barang) {
                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum + $model->jumlah;

                // FIX: Menghapus 'created_at' dan 'updated_at' agar sesuai struktur tabel asli Anda
                DB::table('log_stok')->insert([
                    'barang_id' => $model->barang_id,
                    'user_id' => $model->user_id ?? Auth::id() ?? 1,
                    'tipe_transaksi' => 'MASUK',
                    'jumlah' => $model->jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'tanggal' => $model->tanggal ?? now()->toDateString(),
                ]);

                $barang->stok = $stokSesudah;
                $barang->save();
            }
        });

        static::updated(function (BarangMasuk $model) {
            $original = $model->getOriginal();
            $barang = $model->barang;

            if ($barang) {
                $stokSebelum = $barang->stok;
                $stokDiff = $model->jumlah - $original['jumlah'];
                $stokSesudah = $stokSebelum + $stokDiff;

                // FIX: Menghapus 'updated_at' dari proses update
                DB::table('log_stok')
                    ->where('barang_id', $model->barang_id)
                    ->where('tipe_transaksi', 'MASUK')
                    ->where('jumlah', $original['jumlah'])
                    ->limit(1)
                    ->update([
                        'jumlah' => $model->jumlah,
                        'stok_sesudah' => $stokSesudah,
                    ]);

                $barang->stok = $stokSesudah;
                $barang->save();
            }

            if ($original['barang_id'] !== $model->barang_id) {
                $oldBarang = Barang::find($original['barang_id']);
                if ($oldBarang) {
                    $oldBarang->stok -= $original['jumlah'];
                    $oldBarang->save();
                }
            }
        });

        static::deleted(function (BarangMasuk $model) {
            $barang = $model->barang;
            if ($barang) {
                $barang->stok -= $model->jumlah;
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
