<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoBank Pro — Smart Waste & Circular Economy Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .mesh-bg {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(20, 184, 166, 0.08) 0px, transparent 50%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .receipt-edge {
            background-image: radial-gradient(circle at 10px 0, transparent 6px, #ffffff 6.5px);
            background-size: 20px 12px;
        }
    </style>
</head>
<body class="mesh-bg text-slate-800 antialiased selection:bg-emerald-500 selection:text-white"
      x-data="{
          tab: 'dashboard',
          mobileMenu: false,
          selectedSampahHarga: {{ $daftarSampah->first()->harga_beli_warga ?? 3500 }},
          selectedSampahPoin: {{ $daftarSampah->first()->poin_per_kg ?? 15 }},
          selectedSampahNama: '{{ $daftarSampah->first()->nama_sampah ?? 'Botol Plastik PET Bening' }}',
          beratInput: 2.5,
          wargaNama: '{{ $daftarNasabah->first()->name ?? 'Budi Santoso' }}',
          updateSampah(e) {
              const opt = e.target.options[e.target.selectedIndex];
              this.selectedSampahHarga = parseFloat(opt.dataset.harga || 0);
              this.selectedSampahPoin = parseInt(opt.dataset.poin || 0);
              this.selectedSampahNama = opt.dataset.nama || '';
          },
          updateWarga(e) {
              const opt = e.target.options[e.target.selectedIndex];
              this.wargaNama = opt.dataset.nama || '';
          },
          formatRupiah(angka) {
              return new Intl.NumberFormat('id-ID').format(Math.round(angka));
          }
      }">

<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- SIDEBAR -->
    <aside class="w-full lg:w-72 bg-slate-950 text-white flex flex-col justify-between p-6 lg:sticky lg:top-0 lg:h-screen z-30 shadow-2xl">
        <div>
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3.5">
                    <div class="relative">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-300 flex items-center justify-center text-slate-950 font-black text-xl shadow-lg shadow-emerald-500/30">
                            ♻
                        </div>
                        <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-400 border-2 border-slate-950 rounded-full animate-pulse"></span>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <h1 class="font-extrabold text-lg tracking-tight text-white">EcoBank</h1>
                            <span class="px-1.5 py-0.5 text-[10px] font-bold bg-emerald-500/20 text-emerald-400 rounded-md border border-emerald-500/30">PRO</span>
                        </div>
                        <p class="text-xs text-slate-400 font-medium">Circular Economy OS</p>
                    </div>
                </div>
                <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-xl bg-slate-900 text-slate-300">☰</button>
            </div>

            <nav :class="mobileMenu ? 'block' : 'hidden lg:block'" class="space-y-1.5">
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Analitik & Monitoring</p>
                <button @click="tab = 'dashboard'; mobileMenu = false"
                    :class="tab === 'dashboard' ? 'bg-gradient-to-r from-emerald-500/20 to-teal-500/10 text-emerald-400 border-l-4 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-900'"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    <span>Dashboard Utama</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">Live</span>
                </button>

                <a href="{{ route('chat.index') }}"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-900 transition-all duration-200">
                    <span>Live Chat</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400">Chat</span>
                </a>

                @if(auth()->user()->role === 'admin')
                <p class="px-3 pt-5 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Siklus Operasional</p>
                <button @click="tab = 'setor'; mobileMenu = false"
                    :class="tab === 'setor' ? 'bg-gradient-to-r from-emerald-500/20 to-teal-500/10 text-emerald-400 border-l-4 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-900'"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    <span>Timbang & Setor</span>
                    <span class="text-[10px] font-mono text-emerald-400">01</span>
                </button>

                <button @click="tab = 'tarik'; mobileMenu = false"
                    :class="tab === 'tarik' ? 'bg-gradient-to-r from-emerald-500/20 to-teal-500/10 text-emerald-400 border-l-4 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-900'"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    <span>Penarikan Saldo</span>
                    <span class="text-[10px] font-mono text-sky-400">02</span>
                </button>

                <button @click="tab = 'jual'; mobileMenu = false"
                    :class="tab === 'jual' ? 'bg-gradient-to-r from-emerald-500/20 to-teal-500/10 text-emerald-400 border-l-4 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-900'"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    <span>Jual ke Pengepul</span>
                    <span class="text-[10px] font-mono text-amber-400">03</span>
                </button>

                <button @click="tab = 'nasabah'; mobileMenu = false"
                    :class="tab === 'nasabah' ? 'bg-gradient-to-r from-emerald-500/20 to-teal-500/10 text-emerald-400 border-l-4 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-900'"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    <span>Data Nasabah & Akun</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">{{ $daftarNasabah->count() }}</span>
                </button>
                @endif
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-800/80">
            <div class="p-4 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800/90 border border-slate-700/60">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center font-bold text-emerald-400">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-emerald-400 uppercase tracking-wider font-semibold">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full py-2 text-xs font-semibold text-slate-400 hover:text-rose-400 bg-slate-950/60 hover:bg-rose-950/30 rounded-xl transition">
                        Keluar Sesi →
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-5 md:p-8 lg:p-10 max-w-7xl mx-auto w-full space-y-8">
        <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-6 border-b border-slate-200/80">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    Sistem Manajemen Limbah Sirkular Terintegrasi
                </div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }} 👋
                </h2>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200/90 shadow-sm text-xs font-semibold">
                <button @click="tab = 'setor'" class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">1. Setor & Timbang</button>
                <span class="text-slate-300">→</span>
                <span class="px-3 py-1.5 rounded-xl bg-teal-50 text-teal-700">2. Konversi
                     Saldo</span>
                <span class="text-slate-300">→</span>
                <button @click="tab = 'tarik'" class="px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 hover:bg-sky-100 transition">3. Tarik Tunai</button>
                <span class="text-slate-300">→</span>
                <button @click="tab = 'jual'" class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 transition">4. Jual Pengepul</button>
            </div>
            @endif
        </header>

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-4 rounded-2xl bg-emerald-950 text-emerald-100 shadow-xl border border-emerald-700">
                <span class="text-sm font-medium">✓ {{ session('success') }}</span>
                <button @click="show = false" class="text-emerald-400 hover:text-white text-sm font-bold px-2">✕</button>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-4 rounded-2xl bg-rose-950 text-rose-100 shadow-xl border border-rose-700">
                <span class="text-sm font-medium">! {{ session('error') ?? $errors->first() }}</span>
                <button @click="show = false" class="text-rose-400 hover:text-white text-sm font-bold px-2">✕</button>
            </div>
        @endif

        @if(session('status'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-4 rounded-2xl bg-sky-950 text-sky-100 shadow-xl border border-sky-700">
                <span class="text-sm font-medium">ℹ {{ session('status') }}</span>
                <button @click="show = false" class="text-sky-400 hover:text-white text-sm font-bold px-2">✕</button>
            </div>
        @endif

        <!-- VIEW 1: DASHBOARD -->
        <section x-show="tab === 'dashboard'" x-transition.opacity class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="glass-card p-6 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Sampah Terkumpul</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2 font-mono">{{ number_format($totalBeratMasuk, 1) }}<span class="text-base font-sans text-slate-400 ml-1">kg</span></p>
                </div>
                <div class="glass-card p-6 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ auth()->user()->role === 'admin' ? 'Total Saldo Nasabah' : 'Saldo Tabungan Anda' }}</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2 font-mono">Rp {{ number_format(auth()->user()->role === 'admin' ? $totalSaldoWarga : auth()->user()->saldo, 0, ',', '.') }}</p>
                </div>
                <div class="glass-card p-6 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Gudang Tersedia</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2 font-mono">{{ number_format($stokGudang, 1) }}<span class="text-base font-sans text-slate-400 ml-1">kg</span></p>
                </div>
                <div class="p-6 rounded-3xl bg-gradient-to-br from-slate-900 via-emerald-950 to-teal-900 text-white shadow-xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-200/80">{{ auth()->user()->role === 'admin' ? 'Profit Bersih Pengepul' : 'Eco-Poin Anda' }}</p>
                    <p class="text-3xl font-extrabold text-white mt-2 font-mono">
                        @if(auth()->user()->role === 'admin') Rp {{ number_format($profitBersih, 0, ',', '.') }} @else {{ number_format(auth()->user()->poin) }} Pts @endif
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-8 glass-card p-6 md:p-7 rounded-3xl shadow-sm">
                    <h3 class="text-lg font-extrabold text-slate-900">Tren Penyetoran Sampah Bulanan (kg)</h3>
                    <p class="text-xs text-slate-500 mb-5">Performa akumulasi sampah terpilah tahun {{ date('Y') }}</p>
                    <div class="h-72"><canvas id="barChart"></canvas></div>
                </div>

                <div class="lg:col-span-4 glass-card p-6 md:p-7 rounded-3xl shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Komposisi Jenis Sampah</h3>
                        <p class="text-xs text-slate-500 mb-4">Persentase berdasarkan kategori material</p>
                    </div>
                    <div class="h-56 relative flex items-center justify-center"><canvas id="pieChart"></canvas></div>
                    <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                        <div class="flex items-center gap-2 font-semibold text-slate-600"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Plastik</div>
                        <div class="flex items-center gap-2 font-semibold text-slate-600"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Kertas</div>
                        <div class="flex items-center gap-2 font-semibold text-slate-600"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span> Besi / Logam</div>
                        <div class="flex items-center gap-2 font-semibold text-slate-600"><span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span> Kaca</div>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-3xl shadow-sm overflow-hidden">
                <div class="p-6 md:px-7 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-slate-900">Log Transaksi Penyetoran Terbaru</h3>
                    @if(auth()->user()->role === 'admin')
                    <button @click="tab = 'setor'" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold transition">+ Input Setoran Baru</button>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50/80 text-slate-400 uppercase text-[11px] font-bold">
                            <tr>
                                <th class="px-7 py-4">ID Transaksi</th>
                                <th class="px-6 py-4">Nasabah</th>
                                <th class="px-6 py-4">Material Sampah</th>
                                <th class="px-6 py-4">Berat</th>
                                <th class="px-6 py-4">Nominal Saldo</th>
                                <th class="px-6 py-4 text-right">Eco-Poin</th>
                                <th class="px-7 py-4 text-center">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($riwayatSetor as $item)
                            <tr class="hover:bg-emerald-50/40 transition">
                                <td class="px-6 py-4 text-right font-mono text-xs font-bold text-amber-700">+{{ $item->total_poin }} pts</td>
                                <td class="px-7 py-4 text-center">
                                    <a href="{{ route('transaksi.bukti-pdf', $item->id) }}" target="_blank"
                                    class="inline-block px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold transition">
                                        PDF
                                    </a>
                                </td>
                                <td class="px-7 py-4 font-mono text-xs font-bold text-slate-500">{{ $item->kode_transaksi }}</td>
                                <td class="px-6 py-4 font-bold text-slate-800">{{ $item->nasabah->name }}</td>
                                <td class="px-6 py-4">{{ $item->sampah->nama_sampah }} ({{ $item->sampah->kategori }})</td>
                                <td class="px-6 py-4 font-mono font-bold">{{ number_format($item->berat_kg, 1) }} kg</td>
                                <td class="px-6 py-4 font-mono font-extrabold text-emerald-600">+ Rp {{ number_format($item->total_rp, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right font-mono text-xs font-bold text-amber-700">+{{ $item->total_poin }} pts</td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-7 py-10 text-center text-slate-400">Belum ada data setoran sampah.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        @if(auth()->user()->role === 'admin')
        <!-- VIEW 2: TIMBANG & SETOR -->
        <section x-show="tab === 'setor'" x-cloak x-transition.opacity class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 glass-card p-7 md:p-8 rounded-3xl shadow-sm">
                <h2 class="text-xl font-extrabold text-slate-900 mb-1">Timbang & Konversi Setoran</h2>
                <p class="text-xs text-slate-500 mb-6">Berat timbangan otomatis mengkreditkan saldo & poin warga.</p>
                <form action="{{ route('transaksi.setor') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-2">1. Pilih Nasabah Penyetor</label>
                        <select name="user_id" @change="updateWarga($event)" required class="w-full rounded-2xl bg-white border border-slate-200 text-sm font-semibold p-3.5">
                            @foreach($daftarNasabah as $warga)
                                <option value="{{ $warga->id }}" data-nama="{{ $warga->name }}">{{ $warga->name }} — Saldo: Rp {{ number_format($warga->saldo, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-2">2. Pilih Jenis Sampah Terpilah</label>
                        <select name="sampah_id" @change="updateSampah($event)" required class="w-full rounded-2xl bg-white border border-slate-200 text-sm font-semibold p-3.5">
                            @foreach($daftarSampah as $s)
                                <option value="{{ $s->id }}" data-harga="{{ $s->harga_beli_warga }}" data-poin="{{ $s->poin_per_kg }}" data-nama="{{ $s->nama_sampah }}">
                                    [{{ $s->kategori }}] {{ $s->nama_sampah }} — Rp {{ number_format($s->harga_beli_warga, 0, ',', '.') }}/kg
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-2">3. Berat Hasil Timbangan (kg)</label>
                        <input type="number" step="0.1" min="0.1" name="berat_kg" x-model="beratInput" required class="w-full rounded-2xl bg-white border border-slate-200 font-mono text-2xl font-extrabold p-4">
                    </div>
                    <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-extrabold text-sm shadow-lg">
                        ✓ Konfirmasi & Tambahkan ke Saldo Nasabah
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-white rounded-t-3xl p-7 shadow-xl border border-slate-200/80">
                    <div class="flex items-center justify-between border-b border-dashed border-slate-200 pb-4 mb-5">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-600">Live Preview Struk</span>
                            <h3 class="font-extrabold text-slate-900">Bukti Setoran Digital</h3>
                        </div>
                        <span class="font-mono text-xs bg-slate-100 px-2.5 py-1 rounded-lg">{{ date('d M Y') }}</span>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between"><span class="text-slate-400">Nasabah</span><span class="font-bold" x-text="wargaNama"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Item Sampah</span><span class="font-bold text-right" x-text="selectedSampahNama"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Harga Beli / kg</span><span class="font-mono">Rp <span x-text="formatRupiah(selectedSampahHarga)"></span></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Berat Timbang</span><span class="font-mono font-bold"><span x-text="beratInput || 0"></span> kg</span></div>
                    </div>
                    <div class="mt-6 pt-5 border-t border-dashed border-slate-200 space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold uppercase text-slate-400">Total Saldo Diterima</span>
                            <span class="font-mono text-2xl font-black text-emerald-600">Rp <span x-text="formatRupiah((beratInput || 0) * selectedSampahHarga)"></span></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold uppercase text-slate-400">Bonus Eco-Poin</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-mono text-xs font-bold">+<span x-text="Math.round((beratInput || 0) * selectedSampahPoin)"></span> Pts</span>
                        </div>
                    </div>
                </div>
                <div class="h-3 receipt-edge drop-shadow"></div>
            </div>
        </section>

        <!-- VIEW 3: PENARIKAN SALDO -->
        <section x-show="tab === 'tarik'" x-cloak x-transition.opacity class="max-w-2xl mx-auto glass-card p-8 rounded-3xl shadow-sm">
            <h2 class="text-xl font-extrabold text-slate-900 mb-6">Pencairan Tabungan Sampah</h2>
            <form action="{{ route('transaksi.tarik') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Pilih Nasabah</label>
                    <select name="user_id" required class="w-full rounded-2xl bg-white border border-slate-200 text-sm font-semibold p-3.5">
                        @foreach($daftarNasabah as $warga)
                            <option value="{{ $warga->id }}">{{ $warga->name }} — Saldo: Rp {{ number_format($warga->saldo, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Nominal Penarikan (Rp)</label>
                    <input type="number" min="5000" step="1000" name="nominal_tarik" required placeholder="Minimal Rp 5.000" class="w-full rounded-2xl bg-white border border-slate-200 font-mono text-xl font-extrabold p-4">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Metode Pencairan</label>
                    <select name="metode" class="w-full rounded-2xl bg-white border border-slate-200 text-sm font-semibold p-3.5">
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-4 rounded-2xl bg-slate-900 hover:bg-sky-600 text-white font-extrabold text-sm transition">Proses Pencairan Dana</button>
            </form>
        </section>

        <!-- VIEW 4: JUAL KE PENGEPUL -->
        <section x-show="tab === 'jual'" x-cloak x-transition.opacity class="max-w-2xl mx-auto glass-card p-8 rounded-3xl shadow-sm">
            <h2 class="text-xl font-extrabold text-slate-900 mb-6">Jual Stok Gudang ke Pengepul Besar</h2>
            <form action="{{ route('transaksi.jual') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Pilih Stok Gudang</label>
                    <select name="sampah_id" required class="w-full rounded-2xl bg-white border border-slate-200 text-sm font-semibold p-3.5">
                        @foreach($daftarSampah as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_sampah }} (Stok: {{ $s->stok_gudang_kg }} kg | Jual: Rp {{ number_format($s->harga_jual_pengepul, 0, ',', '.') }}/kg)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Nama Mitra Pengepul</label>
                    <input type="text" name="nama_pengepul" required placeholder="PT. Green Recycle Indonesia" class="w-full rounded-2xl bg-white border border-slate-200 text-sm font-semibold p-3.5">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Berat Dijual (kg)</label>
                    <input type="number" step="0.1" min="1" name="berat_terjual_kg" required class="w-full rounded-2xl bg-white border border-slate-200 font-mono text-xl font-extrabold p-4">
                </div>
                <button type="submit" class="w-full py-4 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-sm transition">Catat Penjualan & Hitung Profit</button>
            </form>
        </section>

        <!-- VIEW 5: DATA NASABAH & REGISTRASI -->
        <section x-show="tab === 'nasabah'" x-cloak x-transition.opacity class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kolom Kiri: Registrasi Manual + Import Massal -->
            <div class="lg:col-span-5 space-y-6 min-w-0">
                <div class="glass-card p-6 md:p-7 rounded-3xl shadow-sm">
                    <h2 class="text-lg font-extrabold text-slate-900 mb-4">Registrasi Nasabah Baru</h2>
                    <form action="{{ route('nasabah.register') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="text" name="name" required placeholder="Nama Lengkap Warga" class="w-full rounded-2xl bg-white border border-slate-200 p-3 text-sm font-semibold">
                        <input type="email" name="email" required placeholder="Email Login" class="w-full rounded-2xl bg-white border border-slate-200 p-3 text-sm font-semibold">
                        <input type="text" name="no_hp" required placeholder="No. WhatsApp" class="w-full rounded-2xl bg-white border border-slate-200 p-3 text-sm font-semibold">
                        <input type="text" name="alamat" required placeholder="Alamat Domisili" class="w-full rounded-2xl bg-white border border-slate-200 p-3 text-sm font-semibold">
                        <div class="grid grid-cols-2 gap-3">
                            <input type="password" name="password" required placeholder="Password" class="w-full rounded-2xl bg-white border border-slate-200 p-3 text-sm font-semibold">
                            <input type="password" name="password_confirmation" required placeholder="Konfirmasi" class="w-full rounded-2xl bg-white border border-slate-200 p-3 text-sm font-semibold">
                        </div>
                        <button type="submit" class="w-full py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm">✓ Simpan Akun Warga</button>
                    </form>
                </div>

                <div class="glass-card p-6 md:p-7 rounded-3xl shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h3 class="text-base font-extrabold text-slate-900">Import Nasabah Massal</h3>
                        <a href="{{ route('nasabah.template') }}"
                           class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition whitespace-nowrap">
                            ↓ Template CSV
                        </a>
                    </div>
                    <form action="{{ route('nasabah.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="file" name="file_nasabah" accept=".xlsx,.xls,.csv" required
                               class="block w-full rounded-2xl bg-white border border-slate-200 p-2.5 text-xs font-semibold file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <button type="submit"
                                class="w-full py-3 rounded-2xl bg-slate-900 hover:bg-emerald-600 text-white font-extrabold text-xs transition">
                            Upload & Import Nasabah
                        </button>
                    </form>
                </div>
            </div>

            <!-- Kolom Kanan: Tabel Nasabah -->
            <div class="lg:col-span-7 glass-card rounded-3xl shadow-sm overflow-hidden min-w-0">
                <div class="p-6 border-b border-slate-100"><h3 class="text-lg font-extrabold text-slate-900">Daftar Nasabah Terdaftar</h3></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50/80 text-slate-400 uppercase text-[11px] font-bold">
                            <tr>
                                <th class="px-6 py-3.5">Nasabah</th>
                                <th class="px-6 py-3.5">Kontak</th>
                                <th class="px-6 py-3.5">Setor</th>
                                <th class="px-6 py-3.5 text-right">Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($daftarNasabah as $warga)
                            <tr>
                                <td class="px-6 py-4"><p class="font-bold">{{ $warga->name }}</p><p class="text-xs text-slate-400">{{ $warga->email }}</p></td>
                                <td class="px-6 py-4 text-xs">{{ $warga->no_hp ?? '-' }}</td>
                                <td class="px-6 py-4 font-mono font-bold">{{ number_format($warga->total_setor_kg ?? 0, 1) }} kg</td>
                                <td class="px-6 py-4 text-right font-mono font-extrabold text-emerald-600">Rp {{ number_format($warga->saldo, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        @endif
    </main>
</div>

<script>
    const barCtx = document.getElementById('barChart').getContext('2d');
    const barGradient = barCtx.createLinearGradient(0, 0, 0, 300);
    barGradient.addColorStop(0, '#10b981');
    barGradient.addColorStop(1, '#0d9488');

    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Total Setoran (kg)',
                data: @json($dataBarChart),
                backgroundColor: barGradient,
                borderRadius: 10,
                barThickness: 22
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { grid: { display: false } }, y: { beginAtZero: true } }
        }
    });

    const kategoriData = @json($komposisiKategori);
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: kategoriData.map(item => item.kategori),
            datasets: [{
                data: kategoriData.map(item => item.total_kg),
                backgroundColor: ['#10b981', '#f59e0b', '#0ea5e9', '#8b5cf6'],
                borderWidth: 4,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: { legend: { display: false } }
        }
    });
</script>
</body>
</html>
