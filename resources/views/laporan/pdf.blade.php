<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok - SembakoStock</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { font-size: 16px; font-weight: bold; }
        .header p { font-size: 11px; color: #666; margin-top: 2px; }
        .periode { font-size: 11px; margin-bottom: 12px; color: #555; }
        .section-title { font-size: 13px; font-weight: bold; margin: 16px 0 6px; padding: 4px 8px; border-left: 4px solid #333; background: #f9fafb; }
        
        /* Pengganti Flexbox khusus DomPDF */
        .summary-table { width: 100%; margin-bottom: 16px; border: none; }
        .summary-table td { border: none; padding: 0 6px 0 0; background: transparent; }
        .summary-card { border: 1px solid #e5e7eb; border-radius: 4px; padding: 8px 12px; background: #fff; }
        .summary-card .label { font-size: 10px; color: #6b7280; font-weight: normal; }
        .summary-card .value { font-size: 14px; font-weight: bold; margin-top: 2px; color: #111827; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { background: #f3f4f6; text-align: left; padding: 6px 8px; border: 0.5px solid #ccc; font-size: 10px; font-weight: bold; }
        td { padding: 5px 8px; border: 0.5px solid #e5e7eb; font-size: 10px; }
        tr:nth-child(even) td { background: #f9fafb; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        tfoot td { font-weight: bold; background: #f3f4f6; border-top: 1.5px solid #aaa; color: #000; }
        .badge-aman { color: #059669; font-weight: bold; }
        .badge-order { color: #dc2626; font-weight: bold; }
        .footer { margin-top: 24px; font-size: 10px; color: #999; text-align: right; }
    </style>
</head>
<body>

    <div class="header">
        <h1>🛒 SembakoStock — Laporan Stok Barang</h1>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <p class="periode">
        Periode: <strong>{{ $tanggalDari ? \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') : '-' }}</strong>
        s/d <strong>{{ $tanggalSampai ? \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') : '-' }}</strong>
        &nbsp;|&nbsp; Jenis: <strong>{{ strtoupper($jenis) }}</strong>
    </p>

    {{-- KARTU RINGKASAN --}}
    <table class="summary-table">
        <tr>
            @if(in_array($jenis, ['semua', 'masuk']))
            <td>
                <div class="summary-card">
                    <div class="label">Total Qty Masuk</div>
                    <div class="value">{{ number_format($dataMasuk->sum('jumlah')) }}</div>
                </div>
            </td>
            @endif
            
            @if(in_array($jenis, ['semua', 'keluar']))
            <td>
                <div class="summary-card">
                    <div class="label">Total Qty Keluar</div>
                    <div class="value">{{ number_format($dataKeluar->sum('jumlah')) }}</div>
                </div>
            </td>
            @endif

            @if(in_array($jenis, ['semua', 'stok']))
            <td>
                <div class="summary-card">
                    <div class="label">Total Stok Saat Ini</div>
                    <div class="value">{{ number_format($dataStok->sum('stok')) }}</div>
                </div>
            </td>
            <td>
                <div class="summary-card">
                    <div class="label">Nilai Total Aset Stok</div>
                    <div class="value">Rp {{ number_format($dataStok->sum(fn($b) => $b->stok * ($b->harga_beli ?? 0)), 0, ',', '.') }}</div>
                </div>
            </td>
            @endif
        </tr>
    </table>

    {{-- BARANG MASUK --}}
    @if(in_array($jenis, ['semua', 'masuk']) && $dataMasuk->count() > 0)
    <div class="section-title">📦 Barang Masuk</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 15%;">Kode</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th style="width: 10%;" class="text-right">Jumlah</th>
                <th style="width: 18%;" class="text-right">Nilai (Harga Beli)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataMasuk as $i => $row)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $row->barang->kode_barang ?? '-' }}</td>
                <td>{{ $row->barang->nama_barang ?? '-' }}</td>
                <td>{{ $row->barang->supplier->nama_supplier ?? '-' }}</td>
                <td class="text-right">{{ number_format($row->jumlah) }}</td>
                <td class="text-right">
                    @if($row->barang && $row->barang->harga_beli)
                        Rp {{ number_format($row->jumlah * $row->barang->harga_beli, 0, ',', '.') }}
                    @else - @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">Total:</td>
                <td class="text-right">{{ number_format($dataMasuk->sum('jumlah')) }}</td>
                <td class="text-right">Rp {{ number_format($dataMasuk->sum(fn($r) => $r->jumlah * ($r->barang->harga_beli ?? 0)), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    {{-- BARANG KELUAR --}}
    @if(in_array($jenis, ['semua', 'keluar']) && $dataKeluar->count() > 0)
    <div class="section-title">🛒 Barang Keluar</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 15%;">Kode</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th style="width: 10%;" class="text-right">Jumlah</th>
                <th style="width: 18%;" class="text-right">Nilai (Harga Jual)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataKeluar as $i => $row)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $row->barang->kode_barang ?? '-' }}</td>
                <td>{{ $row->barang->nama_barang ?? '-' }}</td>
                <td>{{ $row->barang->supplier->nama_supplier ?? '-' }}</td>
                <td class="text-right">{{ number_format($row->jumlah) }}</td>
                <td class="text-right">
                    @if($row->barang && $row->barang->harga_jual)
                        Rp {{ number_format($row->jumlah * $row->barang->harga_jual, 0, ',', '.') }}
                    @else - @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">Total:</td>
                <td class="text-right">{{ number_format($dataKeluar->sum('jumlah')) }}</td>
                <td class="text-right">Rp {{ number_format($dataKeluar->sum(fn($r) => $r->jumlah * ($r->barang->harga_jual ?? 0)), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    {{-- STOK BARANG --}}
    @if(in_array($jenis, ['semua', 'stok']) && $dataStok->count() > 0)
    <div class="section-title">📋 Stok Barang Saat Ini</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th style="width: 8%;" class="text-right">Stok</th>
                <th style="width: 14%;" class="text-right">Harga Beli</th>
                <th style="width: 16%;" class="text-right">Nilai Stok</th>
                <th style="width: 10%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataStok as $i => $row)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $row->kode_barang }}</td>
                <td>{{ $row->nama_barang }}</td>
                <td>
                    @if($row->kategori instanceof \Illuminate\Support\Collection)
                        {{ $row->kategori->pluck('nama_kategori')->implode(', ') ?: '-' }}
                    @else
                        {{ $row->kategori->nama_kategori ?? '-' }}
                    @endif
                </td>
                <td>{{ $row->supplier->nama_supplier ?? '-' }}</td>
                <td class="text-right">{{ number_format($row->stok) }}</td>
                <td class="text-right">{{ $row->harga_beli ? 'Rp '.number_format($row->harga_beli, 0, ',', '.') : '-' }}</td>
                <td class="text-right">Rp {{ number_format($row->stok * ($row->harga_beli ?? 0), 0, ',', '.') }}</td>
                <td class="text-center {{ ($row->stok <= 10) ? 'badge-order' : 'badge-aman' }}">
                    {{ ($row->stok <= 10) ? 'ORDER' : 'AMAN' }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">Total:</td>
                <td class="text-right">{{ number_format($dataStok->sum('stok')) }}</td>
                <td></td>
                <td class="text-right">Rp {{ number_format($dataStok->sum(fn($r) => $r->stok * ($r->harga_beli ?? 0)), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    {{-- RINGKASAN STOK KRITIS --}}
    <div class="section-title">⚠ Ringkasan Stok Kritis</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">Kode</th>
                <th>Nama Barang</th>
                <th style="width: 12%;" class="text-right">Stok</th>
                <th style="width: 12%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $stokKritis = $dataStok->where('stok', '<=', 10);
            @endphp

            @forelse($stokKritis as $i => $row)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $row->kode_barang }}</td>
                <td>{{ $row->nama_barang }}</td>
                <td class="text-right">{{ number_format($row->stok) }}</td>
                <td class="text-center badge-order">ORDER</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">
                    Tidak ada barang yang perlu diorder.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endif

    <div class="footer">
        Dicetak oleh Sistem SembakoStock |
        {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>