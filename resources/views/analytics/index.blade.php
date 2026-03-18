<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analitik - MoneyTracker Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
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
        
        <div class="mb-10 opacity-0 animate-fade-in-up">
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Analitik Keuangan</h1>
            <p class="text-slate-400 text-sm mt-2">Wawasan mendalam tentang arus kas Anda bulan ini.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 opacity-0 animate-fade-in-up" style="animation-delay: 100ms;">
                <h3 class="text-lg font-bold text-white mb-6">Pemasukan vs Pengeluaran</h3>
                <div class="relative h-72 w-full">
                    <canvas id="cashflowChart"></canvas>
                </div>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-7 opacity-0 animate-fade-in-up" style="animation-delay: 200ms;">
                <h3 class="text-lg font-bold text-white mb-6">Distribusi Kategori</h3>
                <div class="relative h-72 w-full flex justify-center">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

        </div>
    </main>

    <script>
        // Set default font color untuk Chart.js
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

        // 1. Bar Chart (Pemasukan vs Pengeluaran)
        const ctxCashflow = document.getElementById('cashflowChart').getContext('2d');
        new Chart(ctxCashflow, {
            type: 'bar',
            data: {
                labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: [5000000, 200000, 1500000, 300000],
                        backgroundColor: 'rgba(16, 185, 129, 0.8)', // Emerald 500
                        borderRadius: 6,
                    },
                    {
                        label: 'Pengeluaran',
                        data: [1200000, 800000, 2100000, 900000],
                        backgroundColor: 'rgba(244, 63, 94, 0.8)', // Rose 500
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false }
                    }
                },
                plugins: {
                    legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } }
                }
            }
        });

        // 2. Doughnut Chart (Kategori Pengeluaran)
        const ctxCategory = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctxCategory, {
            type: 'doughnut',
            data: {
                labels: ['Makan & Minum', 'Transportasi', 'Belanja', 'Tagihan'],
                datasets: [{
                    data: [45, 20, 15, 20],
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.8)', // Indigo
                        'rgba(16, 185, 129, 0.8)', // Emerald
                        'rgba(244, 63, 94, 0.8)',  // Rose
                        'rgba(245, 158, 11, 0.8)'  // Amber
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%', // Bikin lingkarannya tipis elegan
                plugins: {
                    legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8, padding: 20 } }
                }
            }
        });
    </script>
</body>
</html>