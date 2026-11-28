<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat — EcoBank Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.85);
        }
    </style>
</head>
<body class="mesh-bg text-slate-800 antialiased selection:bg-emerald-500 selection:text-white"
      x-data="{ mobileMenu: false }">

<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- SIDEBAR (Sama dengan Dashboard) -->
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
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Navigasi Utama</p>
                <a href="{{ route('dashboard') }}"
                   class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-900 transition-all duration-200">
                    <span>Dashboard Utama</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">Home</span>
                </a>

                <a href="{{ route('chat.index') }}"
                   class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold bg-gradient-to-r from-emerald-500/20 to-teal-500/10 text-emerald-400 border-l-4 border-emerald-400 transition-all duration-200">
                    <span>Live Chat</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400">Aktif</span>
                </a>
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
    <main class="flex-1 p-5 md:p-8 lg:p-10 max-w-6xl mx-auto w-full space-y-6">
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200/80">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    Pusat Bantuan & Koordinasi Setoran
                </div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Live Chat {{ auth()->user()->role === 'admin' ? 'Nasabah' : 'Admin EcoBank' }}
                </h2>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-sm transition">
                ← Kembali ke Dashboard
            </a>
        </header>

        <section class="glass-card rounded-3xl shadow-sm overflow-hidden">
            <!-- Baris Pilihan Kontak -->
            <div class="p-5 md:px-7 bg-slate-50/70 border-b border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-700 font-extrabold">
                        💬
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            {{ auth()->user()->role === 'admin' ? 'Pilih Nasabah' : 'Tujuan Percakapan' }}
                        </p>
                        <p class="text-xs text-slate-500">Pesan diperbarui otomatis setiap 3 detik</p>
                    </div>
                </div>

                <select id="targetUser"
                        class="w-full sm:w-80 rounded-2xl bg-white border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 shadow-sm">
                    @forelse ($contacts as $contact)
                        <option value="{{ $contact->id }}" @selected($contact->id == $targetId)>
                            {{ $contact->name }} ({{ ucfirst($contact->role) }})
                        </option>
                    @empty
                        <option value="">Belum ada kontak tersedia</option>
                    @endforelse
                </select>
            </div>

            <!-- Area Riwayat Pesan -->
            <div id="chatBox" class="h-[380px] overflow-y-auto p-6 space-y-3 bg-white/60">
                <div class="h-full flex items-center justify-center text-xs font-medium text-slate-400">
                    Memuat percakapan...
                </div>
            </div>

            <!-- Form Kirim Pesan -->
            <form id="chatForm" class="p-4 md:px-7 bg-slate-50/80 border-t border-slate-200/70 flex items-center gap-3">
                @csrf
                <input type="text"
                       id="chatInput"
                       placeholder="Tulis pesan atau konfirmasi penjemputan sampah..."
                       autocomplete="off"
                       required
                       class="flex-1 rounded-2xl bg-white border border-slate-200 px-4 py-3 text-sm font-medium text-slate-800 focus:outline-none focus:border-emerald-500 shadow-sm">
                <button type="submit"
                        class="px-5 py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-sm font-extrabold shadow-md shadow-emerald-600/20 transition">
                    Kirim
                </button>
            </form>
        </section>
    </main>
</div>

<script>
    const chatBox = document.getElementById('chatBox');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const targetSelect = document.getElementById('targetUser');
    const myId = {{ auth()->id() }};

    function formatWaktu(isoString) {
        if (!isoString) return '';
        const d = new Date(isoString);
        if (Number.isNaN(d.getTime())) return '';
        return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }

    async function loadMessages() {
        const targetId = targetSelect.value;
        if (!targetId) {
            chatBox.innerHTML = '<div class="h-full flex items-center justify-center text-xs font-medium text-slate-400">Belum ada kontak chat yang tersedia.</div>';
            return;
        }

        const res = await fetch(`{{ route('chat.messages') }}?target_id=${encodeURIComponent(targetId)}`, {
            headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) return;

        const data = await res.json();
        const isNearBottom = chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < 80;

        if (!Array.isArray(data) || data.length === 0) {
            chatBox.innerHTML = '<div class="h-full flex items-center justify-center text-xs font-medium text-slate-400">Belum ada pesan. Mulai percakapan di bawah.</div>';
            return;
        }

        chatBox.innerHTML = '';
        data.forEach(m => {
            const isMe = Number(m.sender_id) === Number(myId);

            const row = document.createElement('div');
            row.className = `flex ${isMe ? 'justify-end' : 'justify-start'}`;

            const bubble = document.createElement('div');
            bubble.className = isMe
                ? 'max-w-[78%] rounded-2xl rounded-br-sm px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-sm'
                : 'max-w-[78%] rounded-2xl rounded-bl-sm px-4 py-2.5 bg-slate-100 text-slate-800 border border-slate-200/70';

            const textEl = document.createElement('p');
            textEl.className = 'text-sm font-medium break-words';
            textEl.textContent = m.message;

            const timeEl = document.createElement('span');
            timeEl.className = `block text-[10px] font-mono mt-1 ${isMe ? 'text-emerald-100/90 text-right' : 'text-slate-400 text-left'}`;
            timeEl.textContent = formatWaktu(m.created_at);

            bubble.appendChild(textEl);
            if (timeEl.textContent) bubble.appendChild(timeEl);
            row.appendChild(bubble);
            chatBox.appendChild(row);
        });

        if (isNearBottom) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    }

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const receiverId = targetSelect.value;
        const message = chatInput.value.trim();
        if (!receiverId || !message) return;

        chatInput.disabled = true;
        try {
            const res = await fetch(`{{ route('chat.send') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ receiver_id: receiverId, message })
            });

            if (res.ok) {
                chatInput.value = '';
                await loadMessages();
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        } finally {
            chatInput.disabled = false;
            chatInput.focus();
        }
    });

    targetSelect.addEventListener('change', () => {
        chatBox.innerHTML = '<div class="h-full flex items-center justify-center text-xs font-medium text-slate-400">Memuat percakapan...</div>';
        loadMessages();
    });

    loadMessages().then(() => {
        chatBox.scrollTop = chatBox.scrollHeight;
    });
    setInterval(loadMessages, 3000);
</script>
</body>
</html>