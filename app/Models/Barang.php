<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'barang_id';

    protected $fillable = [
        'supplier_id',
        'kode_barang',
        'nama_barang',
        'foto_barang',
        'stok',
        'harga_beli',
        'harga_jual',
        'lead_time',
        'safety_stock',
        'reorder_point',
        'status_barang',
        'tanggal_kadaluarsa',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            // Mengatasi error jika nilai reorder_point kosong/null dari form
            $reorderPoint = $model->reorder_point ?? 0;
            
            $model->status_barang =
                $model->stok <= $reorderPoint
                    ? 'PERLU ORDER'
                    : 'AMAN';
        });

        static::saved(function ($model) {
            // PERBAIKAN: Dibungkus dengan validasi agar jika tabel relasi belum siap/kosong tidak memicu error sistem
            if (class_exists(NotifikasiStok::class)) {
                $model->syncNotification();
            }
            if (class_exists(PerhitunganStok::class)) {
                $model->syncPerhitungan();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function supplier()
    {
        return $this->belongsTo(
            Supplier::class,
            'supplier_id',
            'supplier_id'
        );
    }

    public function kategori()
    {
        // PERBAIKAN: Menyamakan struktur foreign key agar mengarah ke primary key kustom 'barang_id'
        return $this->belongsToMany(
            Kategori::class,
            'barang_kategori',
            'barang_id',
            'kategori_id',
            'barang_id',
            'kategori_id'
        );
    }

    public function barangMasuk()
    {
        return $this->hasMany(
            BarangMasuk::class,
            'barang_id',
            'barang_id'
        );
    }

    public function barangKeluar()
    {
        return $this->hasMany(
            BarangKeluar::class,
            'barang_id',
            'barang_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR KATEGORI
    |--------------------------------------------------------------------------
    */

    public function getKategoriLabelAttribute(): string
    {
        return $this->kategori
            ->pluck('nama_kategori')
            ->first() ?? '-';
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR KADALUARSA
    |--------------------------------------------------------------------------
    */

    public function getSisaHariKadaluarsaAttribute(): ?int
    {
        if (!$this->tanggal_kadaluarsa) {
            return null;
        }

        return Carbon::today()->diffInDays(
            $this->tanggal_kadaluarsa,
            false
        );
    }

    public function getStatusKadaluarsaAttribute(): ?string
    {
        $sisa = $this->sisa_hari_kadaluarsa;

        if ($sisa === null) {
            return null;
        }

        return match (true) {
            $sisa < 0   => 'kadaluarsa',
            $sisa <= 7  => 'kritis',
            $sisa <= 30 => 'mendekati',
            default     => 'aman',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI STOK
    |--------------------------------------------------------------------------
    */

    public function syncNotification(): void
    {
        $reorderPoint = $this->reorder_point ?? 0;

        if ($this->stok <= $reorderPoint) {
            NotifikasiStok::updateOrCreate(
                [
                    'barang_id' => $this->barang_id,
                    'status_baca' => 'BELUM',
                ],
                [
                    'pesan' => "Stok {$this->nama_barang} menipis ({$this->stok})",
                    'tanggal' => now(),
                ]
            );
        } else {
            NotifikasiStok::where('barang_id', $this->barang_id)
                ->where('status_baca', 'BELUM')
                ->delete();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN STOK
    |--------------------------------------------------------------------------
    */

    public function syncPerhitungan(): void
    {
        // PERBAIKAN: Menghindari error pembagian nol/nilai null jika transaksi barang keluar masih kosong di database
        $avgKeluar = $this->barangKeluar()->exists() 
            ? (int) round($this->barangKeluar()->avg('jumlah')) 
            : 0;

        PerhitunganStok::updateOrCreate(
            [
                'barang_id' => $this->barang_id,
            ],
            [
                'rata_penjualan' => $avgKeluar,
                'safety_stock' => $this->safety_stock ?? 0,
                'reorder_point' => $this->reorder_point ?? 0,
                'tanggal_hitung' => now()->toDateString(),
            ]
        );
    }
}
