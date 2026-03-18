<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggaran - MoneyTracker Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>
<body class="bg-slate-950 text-slate-300 min-h-screen selection:bg-indigo-500 selection:text-white pb-12 overflow-x-hidden">

    <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-600/20 blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[30%] h-[30%] rounded-full bg-emerald-600/10 blur-[100px] pointer-events-none z-0"></div>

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

    <main class="relative z-10 max-w-7xl mx-auto px-6 py-10">
        
        <div class="mb-10 flex flex-col md:flex-row md:justify-between md:items-end gap-6 opacity-0 animate-fade-in-up">
            <div>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Anggaran Bulanan</h1>
                <p class="text-slate-400 text-sm mt-2">Kendalikan pengeluaran Anda agar tidak melebihi batas.</p>
            </div>
            <button class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-500 hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] active:scale-95 transition-all duration-300 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Buat Anggaran Baru
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 opacity-0 animate-fade-in-up hover:border-indigo-500/30 transition-colors group">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-indigo-500/10 rounded-xl text-indigo-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">Belanja & Hobi</h3>
                    </div>
                    <span class="text-sm font-bold text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-full">45%</span>
                </div>
                
                <div class="mb-2 flex justify-between text-sm">
                    <span class="text-slate-400">Terpakai: <strong class="text-white">Rp 450.000</strong></span>
                    <span class="text-slate-500">Dari Rp 1.000.000</span>
                </div>
                
                <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-emerald-500 to-indigo-500 h-2.5 rounded-full shadow-[0_0_10px_rgba(16,185,129,0.5)]" style="width: 45%"></div>
                </div>
                <p class="text-xs text-slate-500 mt-4 text-center">Tersisa <span class="text-emerald-400 font-bold">Rp 550.000</span> bulan ini.</p>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 opacity-0 animate-fade-in-up delay-100 hover:border-amber-500/30 transition-colors group">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-amber-500/10 rounded-xl text-amber-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">Makan & Minum</h3>
                    </div>
                    <span class="text-sm font-bold text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full">85%</span>
                </div>
                
                <div class="mb-2 flex justify-between text-sm">
                    <span class="text-slate-400">Terpakai: <strong class="text-white">Rp 1.700.000</strong></span>
                    <span class="text-slate-500">Dari Rp 2.000.000</span>
                </div>
                
                <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-amber-500 to-orange-500 h-2.5 rounded-full shadow-[0_0_10px_rgba(245,158,11,0.5)]" style="width: 85%"></div>
                </div>
                <p class="text-xs text-amber-400 mt-4 text-center font-medium">Awas! Anggaran hampir habis.</p>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-rose-500/30 p-7 opacity-0 animate-fade-in-up delay-200 shadow-[0_0_30px_rgba(244,63,94,0.1)] group">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-rose-500/10 rounded-xl text-rose-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">Transportasi</h3>
                    </div>
                    <span class="text-sm font-bold text-rose-400 bg-rose-500/10 px-3 py-1 rounded-full">110%</span>
                </div>
                
                <div class="mb-2 flex justify-between text-sm">
                    <span class="text-slate-400">Terpakai: <strong class="text-rose-400">Rp 550.000</strong></span>
                    <span class="text-slate-500">Dari Rp 500.000</span>
                </div>
                
                <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-rose-500 to-red-600 h-2.5 rounded-full shadow-[0_0_10px_rgba(244,63,94,0.8)]" style="width: 100%"></div>
                </div>
                <p class="text-xs text-rose-400 mt-4 text-center font-bold">Melebihi batas anggaran!</p>
            </div>

        </div>
    </main>
</body>
</html>