<?php

namespace App\Exports;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanExport implements WithMultipleSheets
{
    public function __construct(
        protected string  $jenis,
        protected ?string $tanggalDari,
        protected ?string $tanggalSampai,
    ) {}

    public function sheets(): array
    {
        $sheets = [];

        if (in_array($this->jenis, ['semua', 'masuk'])) {
            $sheets[] = new LaporanMasukSheet($this->tanggalDari, $this->tanggalSampai);
        }

        if (in_array($this->jenis, ['semua', 'keluar'])) {
            $sheets[] = new LaporanKeluarSheet($this->tanggalDari, $this->tanggalSampai);
        }

        if (in_array($this->jenis, ['semua', 'stok'])) {
            $sheets[] = new LaporanStokSheet();
        }

        return $sheets;
    }
}

// =====================
// SHEET: BARANG MASUK
// =====================
class LaporanMasukSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        protected ?string $dari,
        protected ?string $sampai,
    ) {}

    public function title(): string { return 'Barang Masuk'; }

    public function collection()
    {
        return BarangMasuk::with('barang.supplier')
            ->when($this->dari,   fn ($q) => $q->whereDate('tanggal', '>=', $this->dari))
            ->when($this->sampai, fn ($q) => $q->whereDate('tanggal', '<=', $this->sampai))
            ->orderByDesc('tanggal')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Supplier', 'Jumlah', 'Harga Beli', 'Nilai'];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y'),
            $row->barang->kode_barang ?? '-',
            $row->barang->nama_barang ?? '-',
            $row->barang->supplier->nama_supplier ?? '-',
            $row->jumlah,
            $row->barang->harga_beli ?? 0,
            $row->jumlah * ($row->barang->harga_beli ?? 0),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1FAE5']]],
        ];
    }
}

// =====================
// SHEET: BARANG KELUAR
// =====================
class LaporanKeluarSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        protected ?string $dari,
        protected ?string $sampai,
    ) {}

    public function title(): string { return 'Barang Keluar'; }

    public function collection()
    {
        return BarangKeluar::with('barang.supplier')
            ->when($this->dari,   fn ($q) => $q->whereDate('tanggal', '>=', $this->dari))
            ->when($this->sampai, fn ($q) => $q->whereDate('tanggal', '<=', $this->sampai))
            ->orderByDesc('tanggal')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Supplier', 'Jumlah', 'Harga Jual', 'Nilai'];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y'),
            $row->barang->kode_barang ?? '-',
            $row->barang->nama_barang ?? '-',
            $row->barang->supplier->nama_supplier ?? '-',
            $row->jumlah,
            $row->barang->harga_jual ?? 0,
            $row->jumlah * ($row->barang->harga_jual ?? 0),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']]],
        ];
    }
}

// =====================
// SHEET: STOK BARANG
// =====================
class LaporanStokSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function title(): string { return 'Stok Barang'; }

    public function collection()
    {
        return Barang::with(['supplier', 'kategori'])->orderBy('nama_barang')->get();
    }

    public function headings(): array
    {
        return ['No', 'Kode', 'Nama Barang', 'Kategori', 'Supplier', 'Stok', 'Harga Beli', 'Harga Jual', 'Nilai Stok', 'Status'];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $row->kode_barang,
            $row->nama_barang,
            $row->kategori_label,
            $row->supplier->nama_supplier ?? '-',
            $row->stok,
            $row->harga_beli ?? 0,
            $row->harga_jual ?? 0,
            $row->stok * ($row->harga_beli ?? 0),
            $row->status_barang,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']]],
        ];
    }
}
