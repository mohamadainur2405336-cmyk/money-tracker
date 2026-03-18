<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MoneyTracker Premium')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>

<body class="bg-slate-900 text-slate-200 min-h-screen selection:bg-indigo-500 selection:text-white pb-12 overflow-x-hidden">

    <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-500/25 blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[30%] h-[30%] rounded-full bg-rose-500/15 blur-[100px] pointer-events-none z-0"></div>

    <nav class="sticky top-0 z-50 bg-slate-900/70 backdrop-blur-xl border-b border-white/10 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center gap-8">
            <div class="text-white font-extrabold text-2xl flex items-center gap-2 tracking-tight">
                <div class="p-1.5 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <span class="hidden sm:block">Money<span class="text-indigo-400">Tracker.</span></span>
            </div>
            
            <div class="hidden lg:flex gap-6 text-sm font-medium">
                <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'text-white border-b-2 border-indigo-400 pb-5 -mb-5' : 'text-slate-400 hover:text-white transition-colors' }}">Overview</a>
                <a href="{{ url('/transactions') }}" class="{{ request()->is('transactions*') ? 'text-white border-b-2 border-indigo-400 pb-5 -mb-5' : 'text-slate-400 hover:text-white transition-colors' }}">Transaksi</a>
                <a href="{{ url('/analytics') }}" class="{{ request()->is('analytics') ? 'text-white border-b-2 border-indigo-400 pb-5 -mb-5' : 'text-slate-400 hover:text-white transition-colors' }}">Analitik</a>
                <a href="{{ url('/categories') }}" class="{{ request()->is('categories') ? 'text-white border-b-2 border-indigo-400 pb-5 -mb-5' : 'text-slate-400 hover:text-white transition-colors' }}">Kategori</a>
                <a href="{{ url('/budgets') }}" class="{{ request()->is('budgets') ? 'text-white border-b-2 border-indigo-400 pb-5 -mb-5' : 'text-slate-400 hover:text-white transition-colors' }}">Anggaran</a>
                <a href="{{ url('/settings') }}" class="{{ request()->is('settings') ? 'text-white border-b-2 border-indigo-400 pb-5 -mb-5' : 'text-slate-400 hover:text-white transition-colors' }}">Pengaturan</a>
            </div>
        </div>
        <div>
            <button class="flex items-center gap-3 bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 rounded-full transition-all shadow-md">
                <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-indigo-400 to-rose-400"></div>
                <span class="text-sm font-bold text-white">{{ Auth::user()->name ?? 'User' }}</span>
            </button>
        </div>
    </nav>

    <main class="relative z-10 max-w-7xl mx-auto px-6 py-10 animate-fade-in-up">
        @yield('content')
    </main>

</body>
</html>