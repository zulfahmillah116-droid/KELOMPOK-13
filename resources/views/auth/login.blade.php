<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Staf Gudang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg rounded-[2rem] border border-slate-800 bg-slate-900/90 p-10 shadow-2xl shadow-slate-950/40">
        <div class="mb-8 text-center">
            <p class="text-sm uppercase tracking-[0.3em] text-amber-400">Staf Gudang</p>
            <h1 class="mt-4 text-3xl font-semibold text-white">Masuk ke Sistem Persediaan</h1>
            <p class="mt-2 text-slate-400">Gunakan akun staf untuk melihat dashboard stok dan notifikasi.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-3xl border border-slate-700 bg-slate-950 px-5 py-3 text-slate-100 placeholder:text-slate-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/20" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300" for="password">Password</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-3xl border border-slate-700 bg-slate-950 px-5 py-3 text-slate-100 placeholder:text-slate-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/20" />
            </div>
            <div class="flex items-center justify-between text-sm text-slate-400">
                <a href="{{ url('/') }}" class="hover:text-white">Kembali ke landing page</a>
            </div>
            <button type="submit" class="w-full rounded-3xl bg-amber-400 px-5 py-3 text-base font-semibold text-slate-950 transition hover:bg-amber-300">Masuk</button>
        </form>
    </div>
</body>
</html>
