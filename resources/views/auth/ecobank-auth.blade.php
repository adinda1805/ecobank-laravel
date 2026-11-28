<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar Nasabah — EcoBank Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-800 flex items-center justify-center p-4 md:p-8"
      x-data="{ mode: '{{ $errors->has('name') || $errors->has('no_hp') || $errors->has('alamat') ? 'register' : 'login' }}' }">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 via-emerald-950 to-teal-900 text-white p-8 md:p-10 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -right-12 -bottom-12 w-56 h-56 rounded-full bg-emerald-400/20 blur-2xl"></div>
            <div>
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-400 text-slate-950 flex items-center justify-center font-black text-xl">♻</div>
                    <div>
                        <h1 class="font-extrabold text-xl tracking-tight">EcoBank <span class="text-emerald-400">PRO</span></h1>
                        <p class="text-xs text-emerald-200/80">Smart Waste Management</p>
                    </div>
                </div>
                <h2 class="text-2xl md:text-3xl font-extrabold leading-tight mb-4">
                    Ubah Sampah Terpilah Menjadi Saldo Tabungan Digital.
                </h2>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Pantau timbangan setoran secara transparan, kumpulkan Eco-Poin, dan cairkan saldo tabungan kapan saja.
                </p>
            </div>
            <div class="mt-10 p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15 text-xs space-y-1.5">
                <p class="font-bold text-emerald-300 uppercase tracking-wider">Akun Demo Presentasi:</p>
                <p>Admin: <span class="font-mono text-white">admin@ecobank.id</span> / <span class="font-mono">password</span></p>
                <p>Warga: <span class="font-mono text-white">budi@warga.id</span> / <span class="font-mono">password</span></p>
            </div>
        </div>

        <div class="lg:col-span-7 p-8 md:p-10 flex flex-col justify-center">
            <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-100 rounded-2xl mb-6">
                <button @click="mode = 'login'" :class="mode === 'login' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="py-2.5 rounded-xl text-xs font-extrabold transition">
                    Masuk ke Akun
                </button>
                <button @click="mode = 'register'" :class="mode === 'register' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-500'" class="py-2.5 rounded-xl text-xs font-extrabold transition">
                    + Daftar Nasabah Baru
                </button>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <form x-show="mode === 'login'" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@ecobank.id"
                           class="w-full rounded-2xl border border-slate-200 p-3.5 text-sm font-semibold focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full rounded-2xl border border-slate-200 p-3.5 text-sm font-semibold focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>
                <button type="submit" class="w-full py-4 rounded-2xl bg-slate-900 hover:bg-emerald-600 text-white font-extrabold text-sm transition shadow-lg">
                    Masuk ke Dashboard →
                </button>
            </form>

            <form x-show="mode === 'register'" x-cloak action="{{ route('nasabah.register') }}" method="POST" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Dewi Lestari" class="w-full rounded-2xl border border-slate-200 p-3 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nomor WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="0812-3456-7890" class="w-full rounded-2xl border border-slate-200 p-3 text-sm font-semibold">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Email Aktif</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="dewi@warga.id" class="w-full rounded-2xl border border-slate-200 p-3 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Alamat Domisili (RT/RW)</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" required placeholder="Blok C No. 12, RT 04/RW 02" class="w-full rounded-2xl border border-slate-200 p-3 text-sm font-semibold">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Buat Password</label>
                        <input type="password" name="password" required placeholder="Min. 6 karakter" class="w-full rounded-2xl border border-slate-200 p-3 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Ulangi Password</label>
                        <input type="password" name="password_confirmation" required placeholder="Konfirmasi password" class="w-full rounded-2xl border border-slate-200 p-3 text-sm font-semibold">
                    </div>
                </div>
                <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-sm shadow-lg shadow-emerald-600/25 transition">
                    ✓ Buat Akun Nasabah Sekarang
                </button>
            </form>
        </div>
    </div>
</body>
</html>