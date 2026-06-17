<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sistem Informasi Pengendalian Persediaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-7xl px-6 py-16">

        <header class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">

            <div class="max-w-3xl">
                <p class="mb-2 text-sm uppercase tracking-[0.3em] text-amber-400">
                    Sistem Informasi Persediaan
                </p>

                <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl">
                    Rancang Bangun Sistem Informasi Pengendalian Persediaan Barang Dagang Toko Sembako
                </h1>

                <p class="mt-6 text-slate-300">
                    Website ini menggunakan metode Safety Stock dan Reorder Point untuk membantu
                    pemilik toko mengelola stok barang, memantau persediaan, menentukan waktu
                    pemesanan ulang, serta mengelola transaksi penjualan secara efektif.
                </p>
            </div>

            <div class="w-full max-w-xl rounded-3xl bg-slate-900/80 p-8 ring-1 ring-white/10 shadow-2xl">

                <p class="text-sm uppercase tracking-[0.25em] text-amber-300">
                    Masuk Sebagai
                </p>

                <div class="mt-8 grid gap-4 md:grid-cols-3">

                    <a href="{{ url('/admin') }}"
                       class="inline-flex items-center justify-center rounded-2xl bg-amber-400 px-5 py-4 text-sm font-semibold text-slate-950 transition hover:bg-amber-300">
                        Admin Filament
                    </a>

                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center rounded-2xl border border-slate-700 bg-slate-950 px-5 py-4 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Staf Gudang
                    </a>

                </div>

                <p class="mt-6 text-sm text-slate-400">
                    Admin mengelola seluruh data persediaan dan laporan.
                    Kasir mengelola transaksi penjualan dan retur.
                    Staf gudang mengelola stok serta memantau notifikasi persediaan.
                </p>

            </div>

        </header>

        <section class="mt-16 grid gap-8 lg:grid-cols-3">

            <article class="rounded-3xl bg-slate-900/75 p-8 ring-1 ring-white/10">
                <h2 class="text-xl font-semibold text-white">
                    Fitur Utama
                </h2>

                <ul class="mt-6 space-y-3 text-slate-300">
                    <li>• Login Admin, Kasir, dan Staf Gudang</li>
                    <li>• Manajemen Barang dan Kategori</li>
                    <li>• Barang Masuk dan Barang Keluar</li>
                    <li>• Safety Stock dan Reorder Point</li>
                    <li>• Notifikasi Stok Menipis</li>
                    <li>• Laporan Persediaan</li>
                    <li>• Transaksi Penjualan Kasir</li>
                    <li>• Retur Penjualan</li>
                </ul>
            </article>

            <article class="rounded-3xl bg-slate-900/75 p-8 ring-1 ring-white/10">
                <h2 class="text-xl font-semibold text-white">
                    Metode Sistem
                </h2>

                <p class="mt-6 text-slate-300">
                    Sistem menggunakan metode Safety Stock untuk menentukan stok
                    pengaman dan Reorder Point untuk menentukan kapan barang harus
                    dipesan kembali sehingga risiko kehabisan stok dapat diminimalkan.
                </p>
            </article>

            <article class="rounded-3xl bg-slate-900/75 p-8 ring-1 ring-white/10">
                <h2 class="text-xl font-semibold text-white">
                    Hak Akses Pengguna
                </h2>

                <div class="mt-6 space-y-3 text-slate-300">
                    <p><strong>Admin</strong> : Akses penuh seluruh sistem.</p>
                    <p><strong>Kasir</strong> : Transaksi penjualan dan retur.</p>
                    <p><strong>Staf Gudang</strong> : Kelola stok dan notifikasi.</p>
                </div>
            </article>

        </section>

    </div>
</body>
</html>