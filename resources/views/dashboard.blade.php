<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyTracker Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* Mengganti font ke Plus Jakarta Sans (Sering dipakai startup/fintech premium) */
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        .delay-400 { animation-delay: 400ms; }
        
        /* Efek Glow Animasi untuk Lingkaran Chart */
        .glow-ring {
            box-shadow: 0 0 40px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-300 min-h-screen selection:bg-indigo-500 selection:text-white pb-12">

    <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-600/20 blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[30%] h-[30%] rounded-full bg-rose-600/10 blur-[100px] pointer-events-none z-0"></div>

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
        
        <div class="mb-10 flex justify-between items-end opacity-0 animate-fade-in-up">
            <div>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Financial Overview</h1>
                <p class="text-slate-400 text-sm mt-2">Pantau dan kelola arus kas Anda dengan presisi.</p>
            </div>
            <a href="{{ action([\App\Http\Controllers\TransactionController::class, 'create']) }}" class="bg-white text-slate-950 px-6 py-3 rounded-xl font-bold hover:scale-105 hover:shadow-[0_0_20px_rgba(255,255,255,0.3)] active:scale-95 transition-all duration-300 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Transaksi Baru
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            
            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 opacity-0 animate-fade-in-up delay-100 hover:border-indigo-500/30 hover:bg-slate-900/80 transition-all duration-500 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full blur-3xl group-hover:bg-indigo-500/20 transition-all duration-500"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-sm font-medium text-slate-400 mb-2">Total Saldo (Bulan ini)</p>
                        <h3 class="text-4xl font-extrabold bg-clip-text text-transparent {{ $balance < 0 ? 'bg-gradient-to-r from-rose-400 to-red-600' : 'bg-gradient-to-r from-white to-slate-300' }} tracking-tight">
                            Rp {{ number_format($balance, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl text-slate-300 border border-white/5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 opacity-0 animate-fade-in-up delay-200 hover:border-emerald-500/30 hover:bg-slate-900/80 transition-all duration-500 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl group-hover:bg-emerald-500/20 transition-all duration-500"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-sm font-medium text-slate-400 mb-2">Total Pemasukan</p>
                        <h3 class="text-4xl font-extrabold text-white tracking-tight">Rp {{ number_format($income, 0, ',', '.') }}</h3>
                    </div>
                    <div class="p-3 bg-emerald-500/10 rounded-2xl text-emerald-400 border border-emerald-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 opacity-0 animate-fade-in-up delay-300 hover:border-rose-500/30 hover:bg-slate-900/80 transition-all duration-500 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-rose-500/10 rounded-full blur-3xl group-hover:bg-rose-500/20 transition-all duration-500"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-sm font-medium text-slate-400 mb-2">Total Pengeluaran</p>
                        <h3 class="text-4xl font-extrabold text-white tracking-tight">Rp {{ number_format($expense, 0, ',', '.') }}</h3>
                    </div>
                    <div class="p-3 bg-rose-500/10 rounded-2xl text-rose-400 border border-rose-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 lg:col-span-1 opacity-0 animate-fade-in-up delay-400 flex flex-col">
                <h3 class="text-lg font-bold text-white mb-8">Kategori Pengeluaran</h3>
                
                <div class="relative flex-1 flex items-center justify-center min-h-[200px]">
                    <div class="w-48 h-48 rounded-full border-[12px] border-slate-800 flex items-center justify-center relative glow-ring">
                        <div class="absolute inset-0 rounded-full border-[12px] border-indigo-500" style="clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);"></div>
                        <div class="text-center relative z-10">
                            <span class="block text-3xl font-extrabold text-white">100%</span>
                            <span class="text-xs text-slate-400 font-medium">Makan & Minum</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <div class="flex items-center justify-between p-3 bg-white/5 rounded-xl border border-white/5 hover:bg-white/10 transition-colors">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-indigo-500 shadow-[0_0_10px_rgba(99,102,241,0.8)]"></span>
                            <span class="text-sm text-slate-300 font-medium">Makan & Minum</span>
                        </div>
                        <span class="text-sm font-bold text-white">Rp 90.000</span>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-0 lg:col-span-2 overflow-hidden opacity-0 animate-fade-in-up delay-400 flex flex-col">
                <div class="px-7 py-6 border-b border-white/5 flex justify-between items-center bg-white/[0.02]">
                    <h3 class="text-lg font-bold text-white">Aktivitas Terakhir</h3>
                    <button class="text-slate-400 hover:text-white transition-colors text-sm font-medium">
                        Filter 
                    </button>
                </div>
                
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left text-sm">
                        <thead class="text-slate-500 text-xs uppercase tracking-wider bg-slate-900/50">
                            <tr>
                                <th class="px-7 py-4 font-semibold">Tanggal</th>
                                <th class="px-7 py-4 font-semibold">Kategori</th>
                                <th class="px-7 py-4 font-semibold">Catatan</th>
                                <th class="px-7 py-4 font-semibold text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            
                            @forelse ($recentTransactions as $trx)
                            <tr class="hover:bg-white/5 transition-colors duration-200 group">
                                <td class="px-7 py-5 text-slate-400 group-hover:text-slate-300">
                                    {{ date('d M Y', strtotime($trx->date)) }}
                                </td>
                                <td class="px-7 py-5">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                        {{ $trx->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="px-7 py-5 text-slate-200 font-medium">{{ $trx->note }}</td>
                                <td class="px-7 py-5 text-right font-bold {{ $trx->type == 'expense' ? 'text-rose-400' : 'text-emerald-400' }}">
                                    {{ $trx->type == 'expense' ? '- ' : '+ ' }} 
                                    Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-7 py-8 text-center text-slate-500">Belum ada data transaksi.</td>
                            </tr>
                            @endforelse
                            
                        </tbody>
                    </table>
                </div>
                
                <div class="px-7 py-5 border-t border-white/5 bg-white/[0.02] text-center">
                    <a href="{{ action([\App\Http\Controllers\TransactionController::class, 'index']) }}" class="text-sm text-slate-400 hover:text-white font-semibold inline-flex items-center gap-2 transition-colors">
                        Lihat semua aktivitas 
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>

        </div>
    </main>
</body>
</html>