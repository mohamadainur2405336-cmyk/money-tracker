<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - MoneyTracker Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        
        /* Modifikasi tampilan date picker dan select pada mode gelap */
        ::-webkit-calendar-picker-indicator {
            filter: invert(1);
            opacity: 0.5;
            cursor: pointer;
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

    <main class="relative z-10 max-w-3xl mx-auto px-6 py-10">
        
        <div class="mb-8 opacity-0 animate-fade-in-up">
            <a href="{{ action([\App\Http\Controllers\TransactionController::class, 'index']) }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-white transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Catat Transaksi</h1>
            <p class="text-slate-400 text-sm mt-2">Masukkan detail pengeluaran atau pemasukan baru Anda.</p>
        </div>

        <div class="bg-slate-900/60 backdrop-blur-xl rounded-3xl border border-white/10 p-8 shadow-2xl opacity-0 animate-fade-in-up" style="animation-delay: 100ms;">
            
            <form action="{{ action([\App\Http\Controllers\TransactionController::class, 'store']) }}" method="POST" class="space-y-6">
                @csrf <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3">Tipe Transaksi</label>
                    <div class="flex gap-4">
                        <label class="cursor-pointer flex-1">
                            <input type="radio" name="type" value="expense" class="peer sr-only" required checked>
                            <div class="p-4 rounded-2xl border border-white/10 bg-white/5 text-center font-bold text-slate-400 peer-checked:bg-rose-500/10 peer-checked:border-rose-500/50 peer-checked:text-rose-400 transition-all duration-200 hover:bg-white/10">
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                    Pengeluaran
                                </div>
                            </div>
                        </label>
                        
                        <label class="cursor-pointer flex-1">
                            <input type="radio" name="type" value="income" class="peer sr-only" required>
                            <div class="p-4 rounded-2xl border border-white/10 bg-white/5 text-center font-bold text-slate-400 peer-checked:bg-emerald-500/10 peer-checked:border-emerald-500/50 peer-checked:text-emerald-400 transition-all duration-200 hover:bg-white/10">
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                    Pemasukan
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="amount" class="block text-sm font-semibold text-slate-300 mb-2">Nominal (Rp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-slate-500 font-bold">Rp</span>
                        </div>
                        <input type="number" name="amount" id="amount" placeholder="0" required min="1"
                            class="w-full bg-slate-950/50 border border-white/10 rounded-2xl py-4 pl-12 pr-4 text-white text-xl font-bold focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="date" class="block text-sm font-semibold text-slate-300 mb-2">Tanggal</label>
                        <input type="date" name="date" id="date" required value="{{ date('Y-m-d') }}"
                            class="w-full bg-slate-950/50 border border-white/10 rounded-2xl px-4 py-3.5 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium">
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-slate-300 mb-2">Kategori</label>
                        <select name="category_id" id="category_id" required
                            class="w-full bg-slate-950/50 border border-white/10 rounded-2xl px-4 py-3.5 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium appearance-none">
                            <option value="" disabled selected class="text-slate-500">Pilih Kategori...</option>
                            @isset($categories)
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" class="bg-slate-900 text-white">{{ $category->name }}</option>
                                @endforeach
                            @else
                                <option value="1" class="bg-slate-900 text-white">Makan & Minum</option>
                                <option value="2" class="bg-slate-900 text-white">Transportasi</option>
                                <option value="3" class="bg-slate-900 text-white">Gaji</option>
                            @endisset
                        </select>
                    </div>
                </div>

                <div>
                    <label for="note" class="block text-sm font-semibold text-slate-300 mb-2">Catatan <span class="text-slate-500 font-normal">(Opsional)</span></label>
                    <textarea name="note" id="note" rows="3" placeholder="Contoh: Makan siang bareng tim"
                        class="w-full bg-slate-950/50 border border-white/10 rounded-2xl px-4 py-3.5 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-medium placeholder:text-slate-600 resize-none"></textarea>
                </div>

                <div class="pt-4 flex flex-col sm:flex-row-reverse gap-4">
                    <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-500 hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] active:scale-95 transition-all duration-300 flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Transaksi
                    </button>
                    <a href="{{ action([\App\Http\Controllers\TransactionController::class, 'index']) }}" class="w-full sm:w-auto px-8 py-4 bg-white/5 text-white text-center rounded-2xl font-bold border border-white/10 hover:bg-white/10 active:scale-95 transition-all duration-300">
                        Batal
                    </a>
                </div>

            </form>
        </div>

    </main>
</body>
</html>