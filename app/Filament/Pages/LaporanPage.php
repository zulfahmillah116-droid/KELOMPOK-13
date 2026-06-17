<?php

namespace App\Filament\Pages;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema; // Menggunakan Schema untuk Filament v4
use Filament\Pages\Page;
use Filament\Actions\Action;
use Illuminate\Support\Carbon;

class LaporanPage extends Page implements HasForms
{
    use InteractsWithForms;

    // Properti pendukung halaman
    protected static ?string $navigationLabel = 'Laporan';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $title = 'Laporan Stok';
    protected static ?int $navigationSort = 10;
    
    // Non-static view properti
    protected string $view = 'filament.pages.laporan-page';

    // Filter state
    public ?string $jenis        = 'semua';
    public ?string $tanggal_dari = null;
    public ?string $tanggal_sampai = null;

    public function mount(): void
    {
        $this->tanggal_dari    = Carbon::now()->startOfMonth()->toDateString();
        $this->tanggal_sampai  = Carbon::now()->toDateString();
        $this->form->fill([
            'jenis'           => $this->jenis,
            'tanggal_dari'    => $this->tanggal_dari,
            'tanggal_sampai'  => $this->tanggal_sampai,
        ]);
    }

    // Menggunakan objek Schema menyesuaikan update core Filament v4
    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Select::make('jenis')
                    ->label('Jenis Laporan')
                    ->options([
                        'semua'   => 'Semua (Masuk & Keluar)',
                        'masuk'   => 'Barang Masuk',
                        'keluar'  => 'Barang Keluar',
                        'stok'    => 'Stok Barang',
                    ])
                    ->default('semua')
                    ->live(),

                DatePicker::make('tanggal_dari')
                    ->label('Dari Tanggal')
                    ->displayFormat('d/m/Y')
                    ->native(false)
                    ->live(),

                DatePicker::make('tanggal_sampai')
                    ->label('Sampai Tanggal')
                    ->displayFormat('d/m/Y')
                    ->native(false)
                    ->live(),
            ])
            ->columns(3)
            ->statePath('');
    }

    // =====================
    // DATA GETTER
    // =====================

    public function getDataMasuk(): \Illuminate\Support\Collection
    {
        return BarangMasuk::with('barang.supplier')
            ->when($this->tanggal_dari,    fn ($q) => $q->whereDate('tanggal', '>=', $this->tanggal_dari))
            ->when($this->tanggal_sampai,  fn ($q) => $q->whereDate('tanggal', '<=', $this->tanggal_sampai))
            ->orderByDesc('tanggal')
            ->get();
    }

    public function getDataKeluar(): \Illuminate\Support\Collection
    {
        return BarangKeluar::with('barang.supplier')
            ->when($this->tanggal_dari,    fn ($q) => $q->whereDate('tanggal', '>=', $this->tanggal_dari))
            ->when($this->tanggal_sampai,  fn ($q) => $q->whereDate('tanggal', '<=', $this->tanggal_sampai))
            ->orderByDesc('tanggal')
            ->get();
    }

    public function getDataStok(): \Illuminate\Support\Collection
    {
        return Barang::with(['supplier', 'kategori'])
            ->orderBy('nama_barang')
            ->get();
    }

    // =====================
    // SUMMARY
    // =====================

    public function getSummary(): array
    {
        $masuk  = $this->getDataMasuk();
        $keluar = $this->getDataKeluar();
        $stok   = Barang::all();

        return [
            'total_masuk'       => $masuk->sum('jumlah'),
            'total_keluar'      => $keluar->sum('jumlah'),
            'total_stok'        => $stok->sum('stok'),
            'nilai_stok'        => $stok->sum(fn ($b) => $b->stok * ($b->harga_beli ?? 0)),
        ];
    }

    // =====================
    // ACTIONS
    // =====================

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document')
                ->color('danger')
                ->url(fn () => route('laporan.pdf', [
                    'jenis'          => $this->jenis,
                    'tanggal_dari'   => $this->tanggal_dari,
                    'tanggal_sampai' => $this->tanggal_sampai,
                ]))
                ->openUrlInNewTab(),

            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->url(fn () => route('laporan.excel', [
                    'jenis'          => $this->jenis,
                    'tanggal_dari'   => $this->tanggal_dari,
                    'tanggal_sampai' => $this->tanggal_sampai,
                ])),
        ];
    }
}
