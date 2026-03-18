<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - MoneyTracker Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>
<body class="bg-slate-950 text-slate-300 min-h-screen selection:bg-indigo-500 selection:text-white pb-12">

    <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-600/20 blur-[120px] pointer-events-none z-0"></div>

    <nav class="sticky top-0 z-50 bg-slate-950/70 backdrop-blur-xl border-b border-white/5 px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-8">
            <div class="text-white font-extrabold text-2xl flex items-center gap-2 tracking-tight">
                <div class="p-1.5 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <span class="hidden sm:block">Money<span class="text-indigo-400">Tracker.</span></span>
            </div>
            
            <div class="hidden lg:flex gap-6 text-sm font-medium">
                <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'text-white border-b-2 border-indigo-500 pb-5 -mb-5' : 'text-slate-500 hover:text-slate-300 transition-colors' }}">Overview</a>
                
                <a href="{{ url('/transactions') }}" class="{{ request()->is('transactions*') ? 'text-white border-b-2 border-indigo-500 pb-5 -mb-5' : 'text-slate-500 hover:text-slate-300 transition-colors' }}">Transaksi</a>
                
                <a href="{{ url('/analytics') }}" class="{{ request()->is('analytics') ? 'text-white border-b-2 border-indigo-500 pb-5 -mb-5' : 'text-slate-500 hover:text-slate-300 transition-colors' }}">Analitik</a>
                
                <a href="{{ url('/categories') }}" class="{{ request()->is('categories') ? 'text-white border-b-2 border-indigo-500 pb-5 -mb-5' : 'text-slate-500 hover:text-slate-300 transition-colors' }}">Kategori</a>

                <a href="{{ url('/budgets') }}" class="{{ request()->is('budgets') ? 'text-white border-b-2 border-indigo-500 pb-5 -mb-5' : 'text-slate-500 hover:text-slate-300 transition-colors' }}">Anggaran</a>

                <a href="{{ url('/settings') }}" class="{{ request()->is('settings') ? 'text-white border-b-2 border-indigo-500 pb-5 -mb-5' : 'text-slate-500 hover:text-slate-300 transition-colors' }}">Pengaturan</a>
            </div>
        </div>
        <div>
            <button class="flex items-center gap-3 bg-white/5 hover:bg-white/10 border border-white/10 px-4 py-2 rounded-full transition-all">
                <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-indigo-500 to-rose-500"></div>
                <span class="text-sm font-medium text-white">{{ Auth::user()->name ?? 'User' }}</span>
            </button>
        </div>
    </nav>

    <main class="relative z-10 max-w-4xl mx-auto px-6 py-10">
        
        <div class="mb-10 opacity-0 animate-fade-in-up">
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Pengaturan Akun</h1>
            <p class="text-slate-400 text-sm mt-2">Kelola informasi profil, preferensi, dan keamanan Anda.</p>
        </div>

        <div class="space-y-8">
            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-8 opacity-0 animate-fade-in-up" style="animation-delay: 100ms;">
                <h3 class="text-xl font-bold text-white mb-6">Profil Pengguna</h3>
                <form class="space-y-6">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-slate-300 mb-2">Nama Lengkap</label>
                            <input type="text" value="{{ Auth::user()->name ?? 'Pengguna' }}" class="w-full bg-slate-950/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium">
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-slate-300 mb-2">Email</label>
                            <input type="email" value="{{ Auth::user()->email ?? 'email@anda.com' }}" class="w-full bg-slate-950/50 border border-white/10 rounded-xl px-4 py-3 text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium" disabled>
                            <p class="text-xs text-slate-500 mt-2">*Email tidak dapat diubah</p>
                        </div>
                    </div>
                    <div class="pt-2 flex justify-end">
                        <button type="button" class="px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold border border-white/10 transition-colors">
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-8 opacity-0 animate-fade-in-up" style="animation-delay: 200ms;">
                <h3 class="text-xl font-bold text-white mb-6">Ubah Password</h3>
                <form class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">Password Saat Ini</label>
                        <input type="password" placeholder="Masukkan password lama" class="w-full bg-slate-950/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium">
                    </div>
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-slate-300 mb-2">Password Baru</label>
                            <input type="password" placeholder="Minimal 8 karakter" class="w-full bg-slate-950/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium">
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-slate-300 mb-2">Konfirmasi Password Baru</label>
                            <input type="password" placeholder="Ulangi password baru" class="w-full bg-slate-950/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium">
                        </div>
                    </div>
                    <div class="pt-2 flex justify-between items-center">
                        <button type="button" class="text-rose-400 hover:text-rose-300 text-sm font-bold flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout / Keluar
                        </button>
                        
                        <button type="button" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold transition-all shadow-[0_0_15px_rgba(99,102,241,0.3)]">
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </main>
</body>
</html>