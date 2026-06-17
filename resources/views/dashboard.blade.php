<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Staf Gudang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-6xl px-6 py-12">
        <header class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-amber-400">Dashboard Staf Gudang</p>
                <h1 class="mt-2 text-3xl font-semibold text-white">Ringkasan Persediaan</h1>
                <p class="mt-2 text-slate-400">Hanya akun staf dapat melihat informasi stok, notifikasi, dan laporan singkat.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="flex items-center gap-3">
                @csrf
                <button type="submit" class="rounded-3xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Logout</button>
            </form>
        </header>

        <div class="grid gap-6 lg:grid-cols-3">
            <article class="rounded-3xl bg-slate-900/80 p-6 ring-1 ring-white/10 shadow-xl">
                <h2 class="text-sm uppercase tracking-[0.25em] text-amber-300">Supplier</h2>
                <p class="mt-4 text-4xl font-semibold text-white">{{ $summary['supplier_count'] }}</p>
                <p class="mt-2 text-slate-400">Total supplier terdaftar.</p>
            </article>
            <article class="rounded-3xl bg-slate-900/80 p-6 ring-1 ring-white/10 shadow-xl">
                <h2 class="text-sm uppercase tracking-[0.25em] text-amber-300">Barang</h2>
                <p class="mt-4 text-4xl font-semibold text-white">{{ $summary['barang_count'] }}</p>
                <p class="mt-2 text-slate-400">Total jenis barang stok.</p>
            </article>
            <article class="rounded-3xl bg-slate-900/80 p-6 ring-1 ring-white/10 shadow-xl">
                <h2 class="text-sm uppercase tracking-[0.25em] text-amber-300">Kategori</h2>
                <p class="mt-4 text-4xl font-semibold text-white">{{ $summary['kategori_count'] }}</p>
                <p class="mt-2 text-slate-400">Total kategori produk.</p>
            </article>
        </div>

        <section class="mt-10 grid gap-6 lg:grid-cols-2">
            <article class="rounded-3xl bg-slate-900/80 p-6 ring-1 ring-white/10 shadow-xl">
                <h2 class="text-xl font-semibold text-white">Stok Mendekati Reorder Point</h2>
                <p class="mt-3 text-slate-400">Jumlah barang yang memerlukan perhatian.</p>
                <p class="mt-6 text-3xl font-semibold text-white">{{ $summary['low_stock_count'] }}</p>
            </article>
            <article class="rounded-3xl bg-slate-900/80 p-6 ring-1 ring-white/10 shadow-xl">
                <h2 class="text-xl font-semibold text-white">Notifikasi Terbaru</h2>
                <ul class="mt-5 space-y-4 text-slate-300">
                    @forelse ($notifications as $notification)
                        <li class="rounded-3xl bg-slate-950/70 p-4">
                            <p class="font-semibold text-white">{{ $notification->pesan }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $notification->tanggal->format('d M Y H:i') }}</p>
                        </li>
                    @empty
                        <li class="rounded-3xl bg-slate-950/70 p-4 text-slate-400">Tidak ada notifikasi terbaru.</li>
                    @endforelse
                </ul>
            </article>
        </section>
    </div>
</body>
</html>
