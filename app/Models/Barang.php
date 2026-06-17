<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Models\BarangKeluar;
use App\Models\NotifikasiStok;
use App\Models\PerhitunganStok;

class Barang extends Model
{
    use HasFactory;

    protected $table      = 'barang';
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
        'tanggal_kadaluarsa', // <-- TAMBAHAN BARU
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date', // <-- TAMBAHAN BARU
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            if ($model->stok <= $model->reorder_point) {
                $model->status_barang = 'PERLU ORDER';
            } else {
                $model->status_barang = 'AMAN';
            }
        });

        static::saved(function ($model) {
            $model->syncNotification();
            $model->syncPerhitungan();
        });
    }

    // =====================
    // HELPER KADALUARSA
    // =====================

    /**
     * Hitung berapa hari lagi sampai kadaluarsa.
     * Mengembalikan null jika tidak ada tanggal kadaluarsa.
     */
    public function getSisaHariKadaluarsaAttribute(): ?int
    {
        if (!$this->tanggal_kadaluarsa) {
            return null;
        }

        return (int) Carbon::today()->diffInDays($this->tanggal_kadaluarsa, false);
    }

    /**
     * Status kadaluarsa: 'kadaluarsa', 'kritis', 'mendekati', 'aman', atau null.
     */
    public function getStatusKadaluarsaAttribute(): ?string
    {
        $sisa = $this->sisa_hari_kadaluarsa;

        if ($sisa === null) return null;
        if ($sisa < 0)   return 'kadaluarsa';
        if ($sisa <= 7)  return 'kritis';
        if ($sisa <= 30) return 'mendekati';

        return 'aman';
    }

    // =====================
    // RELATIONS
    // =====================

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }

    public function kategori()
    {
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
        return $this->hasMany(BarangMasuk::class, 'barang_id');
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class, 'barang_id');
    }

    // =====================
    // ACCESSORS
    // =====================

    public function getKategoriLabelAttribute(): string
    {
        return $this->kategori->pluck('nama_kategori')->first() ?? '-';
    }

    // =====================
    // SYNC METHODS
    // =====================

    public function syncNotification(): void
    {
        if ($this->stok <= $this->reorder_point) {
            NotifikasiStok::updateOrCreate(
                ['barang_id' => $this->barang_id, 'status_baca' => 'BELUM'],
                ['pesan' => sprintf('Stok %s menipis (%s)', $this->nama_barang, $this->stok), 'tanggal' => Carbon::now()]
            );
        } else {
            NotifikasiStok::where('barang_id', $this->barang_id)
                ->where('status_baca', 'BELUM')
                ->delete();
        }
    }

    public function syncPerhitungan(): void
    {
        PerhitunganStok::updateOrCreate(
            ['barang_id' => $this->barang_id],
            [
                'rata_penjualan' => (int) round($this->barangKeluar()->avg('jumlah')),
                'safety_stock'   => $this->safety_stock,
                'reorder_point'  => $this->reorder_point,
                'tanggal_hitung' => Carbon::now()->toDateString(),
            ]
        );
    }
}
