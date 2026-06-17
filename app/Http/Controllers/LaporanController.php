<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // =====================
    // EXPORT PDF
    // =====================
    public function exportPdf(Request $request)
    {
        $jenis          = $request->get('jenis', 'semua');
        $tanggalDari    = $request->get('tanggal_dari');
        $tanggalSampai  = $request->get('tanggal_sampai');

        $dataMasuk  = collect();
        $dataKeluar = collect();
        $dataStok   = collect();

        if (in_array($jenis, ['semua', 'masuk'])) {
            $dataMasuk = BarangMasuk::with('barang.supplier')
                ->when($tanggalDari,   fn ($q) => $q->whereDate('tanggal', '>=', $tanggalDari))
                ->when($tanggalSampai, fn ($q) => $q->whereDate('tanggal', '<=', $tanggalSampai))
                ->orderByDesc('tanggal')
                ->get();
        }

        if (in_array($jenis, ['semua', 'keluar'])) {
            $dataKeluar = BarangKeluar::with('barang.supplier')
                ->when($tanggalDari,   fn ($q) => $q->whereDate('tanggal', '>=', $tanggalDari))
                ->when($tanggalSampai, fn ($q) => $q->whereDate('tanggal', '<=', $tanggalSampai))
                ->orderByDesc('tanggal')
                ->get();
        }

        if (in_array($jenis, ['semua', 'stok'])) {
            $dataStok = Barang::with(['supplier', 'kategori'])->orderBy('nama_barang')->get();
        }

      $pdf = Pdf::loadView('laporan.pdf', compact(
                'jenis',
                'tanggalDari',
                'tanggalSampai',
                'dataMasuk',
                'dataKeluar',
                'dataStok'
            ))->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-stok-' . now()->format('Ymd') . '.pdf');
    }

    // =====================
    // EXPORT EXCEL (NATIVE METHOD)
    // =====================
    public function exportExcel(Request $request)
    {
        $jenis          = $request->get('jenis', 'semua');
        $tanggalDari    = $request->get('tanggal_dari');
        $tanggalSampai  = $request->get('tanggal_sampai');

        $dataMasuk  = collect();
        $dataKeluar = collect();
        $dataStok   = collect();

        // 1. Ambil data sesuai dengan filter jenis yang dipilih
        if (in_array($jenis, ['semua', 'masuk'])) {
            $dataMasuk = BarangMasuk::with('barang.supplier')
                ->when($tanggalDari,   fn ($q) => $q->whereDate('tanggal', '>=', $tanggalDari))
                ->when($tanggalSampai, fn ($q) => $q->whereDate('tanggal', '<=', $tanggalSampai))
                ->orderByDesc('tanggal')->get();
        }

        if (in_array($jenis, ['semua', 'keluar'])) {
            $dataKeluar = BarangKeluar::with('barang.supplier')
                ->when($tanggalDari,   fn ($q) => $q->whereDate('tanggal', '>=', $tanggalDari))
                ->when($tanggalSampai, fn ($q) => $q->whereDate('tanggal', '<=', $tanggalSampai))
                ->orderByDesc('tanggal')->get();
        }

        if (in_array($jenis, ['semua', 'stok'])) {
            $dataStok = Barang::with(['supplier', 'kategori'])->orderBy('nama_barang')->get();
        }

        // 2. Render struktur tabel HTML dari view laporan.pdf menjadi string text
        $html = view('laporan.pdf', compact(
            'jenis', 'tanggalDari', 'tanggalSampai',
            'dataMasuk', 'dataKeluar', 'dataStok'
        ))->render();

        $filename = 'laporan-stok-' . now()->format('Ymd') . '.xls';

        // 3. Kirim response stream dengan header khusus Microsoft Excel (.xls)
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'max-age=0');
    }
}
