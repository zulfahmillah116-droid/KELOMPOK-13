<x-filament-panels::page>

    {{-- FILTER --}}
    <x-filament::section>
        <x-slot name="heading">Filter Laporan</x-slot>
        {{ $this->form }}
    </x-filament::section>

    {{-- SUMMARY DASHBOARD --}}
    @php $summary = $this->getSummary(); @endphp

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:16px;">

        {{-- TOTAL MASUK --}}
        <div style="position:relative;overflow:hidden;border-radius:12px;border:1px solid #e5e7eb;background:#ffffff;padding:20px;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;">
                <div>
                    <p style="margin:0;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#6b7280;">Total Masuk</p>
                    <p style="margin:8px 0 0 0;font-size:28px;font-weight:700;color:#111827;">{{ number_format($summary['total_masuk']) }}</p>
                    <p style="margin:4px 0 0 0;font-size:12px;color:#9ca3af;">unit barang masuk</p>
                </div>
                <div style="width:44px;height:44px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#ecfdf5;">
                    <svg style="width:22px;height:22px;color:#059669;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                </div>
            </div>
            <div style="position:absolute;left:0;right:0;bottom:0;height:4px;background:#10b981;"></div>
        </div>

        {{-- TOTAL KELUAR --}}
        <div style="position:relative;overflow:hidden;border-radius:12px;border:1px solid #e5e7eb;background:#ffffff;padding:20px;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;">
                <div>
                    <p style="margin:0;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#6b7280;">Total Keluar</p>
                    <p style="margin:8px 0 0 0;font-size:28px;font-weight:700;color:#111827;">{{ number_format($summary['total_keluar']) }}</p>
                    <p style="margin:4px 0 0 0;font-size:12px;color:#9ca3af;">unit barang keluar</p>
                </div>
                <div style="width:44px;height:44px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#fff1f2;">
                    <svg style="width:22px;height:22px;color:#e11d48;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 7.5L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                </div>
            </div>
            <div style="position:absolute;left:0;right:0;bottom:0;height:4px;background:#f43f5e;"></div>
        </div>

        {{-- TOTAL STOK --}}
        <div style="position:relative;overflow:hidden;border-radius:12px;border:1px solid #e5e7eb;background:#ffffff;padding:20px;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;">
                <div>
                    <p style="margin:0;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#6b7280;">Total Stok</p>
                    <p style="margin:8px 0 0 0;font-size:28px;font-weight:700;color:#111827;">{{ number_format($summary['total_stok']) }}</p>
                    <p style="margin:4px 0 0 0;font-size:12px;color:#9ca3af;">unit di gudang</p>
                </div>
                <div style="width:44px;height:44px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#eff6ff;">
                    <svg style="width:22px;height:22px;color:#2563eb;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25M21 7.5v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9.75v9.75" />
                    </svg>
                </div>
            </div>
            <div style="position:absolute;left:0;right:0;bottom:0;height:4px;background:#3b82f6;"></div>
        </div>

        {{-- NILAI STOK --}}
        <div style="position:relative;overflow:hidden;border-radius:12px;border:1px solid #e5e7eb;background:#ffffff;padding:20px;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;">
                <div>
                    <p style="margin:0;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#6b7280;">Nilai Stok</p>
                    <p style="margin:8px 0 0 0;font-size:28px;font-weight:700;color:#111827;">Rp {{ number_format($summary['nilai_stok'], 0, ',', '.') }}</p>
                    <p style="margin:4px 0 0 0;font-size:12px;color:#9ca3af;">estimasi harga beli</p>
                </div>
                <div style="width:44px;height:44px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#fffbeb;">
                    <svg style="width:22px;height:22px;color:#d97706;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182.553-.44 1.278-.659 2.003-.659.725 0 1.45.22 2.003.659l.621.464M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div style="position:absolute;left:0;right:0;bottom:0;height:4px;background:#f59e0b;"></div>
        </div>

    </div>

    {{-- RINGKASAN DETAIL --}}
    <x-filament::section class="mt-2">
        <x-slot name="heading">Ringkasan Aktivitas</x-slot>
        <x-slot name="description">Aktivitas pergerakan stok pada periode yang dipilih</x-slot>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">

            <div style="display:flex;align-items:center;gap:16px;border-radius:10px;border:1px solid #e5e7eb;padding:16px;">
                <div style="width:40px;height:40px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:9999px;background:#d1fae5;">
                    <svg style="width:20px;height:20px;color:#059669;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 10-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 10-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v11.177M16.5 7.573V5.25c0-.621-.504-1.125-1.125-1.125H4.125C3.504 4.125 3 4.629 3 5.25v9.375m12.75-7.052H21l-3.75-3.75v3.75H16.5z" />
                    </svg>
                </div>
                <div>
                    <p style="margin:0;font-size:12px;color:#6b7280;">Barang Masuk</p>
                    <p style="margin:0;font-size:18px;font-weight:600;color:#111827;">{{ number_format($this->getDataMasuk()->sum('jumlah')) }} unit</p>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:16px;border-radius:10px;border:1px solid #e5e7eb;padding:16px;">
                <div style="width:40px;height:40px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:9999px;background:#ffe4e6;">
                    <svg style="width:20px;height:20px;color:#e11d48;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.994-4.693 2.602-7.151.224-.913-.495-1.778-1.434-1.778H5.25M7.5 14.25L5.106 5.272M6 18.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </div>
                <div>
                    <p style="margin:0;font-size:12px;color:#6b7280;">Barang Keluar</p>
                    <p style="margin:0;font-size:18px;font-weight:600;color:#111827;">{{ number_format($this->getDataKeluar()->sum('jumlah')) }} unit</p>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:16px;border-radius:10px;border:1px solid #e5e7eb;padding:16px;">
                <div style="width:40px;height:40px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:9999px;background:#fef3c7;">
                    <svg style="width:20px;height:20px;color:#d97706;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <p style="margin:0;font-size:12px;color:#6b7280;">Stok Kritis</p>
                    <p style="margin:0;font-size:18px;font-weight:600;color:#111827;">{{ $this->getDataStok()->filter(fn ($b) => $b->stok <= $b->reorder_point)->count() }} barang</p>
                </div>
            </div>

        </div>
    </x-filament::section>

</x-filament-panels::page>