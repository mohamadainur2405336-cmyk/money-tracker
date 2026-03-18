@extends('layouts.app')

@section('title', 'Riwayat Transaksi - MoneyTracker Premium')

@section('content')
    <div class="mb-10 flex flex-col md:flex-row md:justify-between md:items-end gap-6 opacity-0 animate-fade-in-up">
        <div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Riwayat Transaksi</h1>
            <p class="text-slate-400 text-sm mt-2">Daftar lengkap semua aktivitas keuangan Anda.</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ action([\App\Http\Controllers\TransactionController::class, 'create']) }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-500 hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] active:scale-95 transition-all duration-300 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Tambah Data
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 bg-emerald-500/20 border border-emerald-500/50 text-emerald-400 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in-up">
            <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 overflow-hidden opacity-0 animate-fade-in-up" style="animation-delay: 100ms;">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-400 text-xs uppercase tracking-wider bg-slate-800/50 border-b border-white/5">
                    <tr>
                        <th class="px-8 py-5 font-semibold">Tanggal</th>
                        <th class="px-8 py-5 font-semibold">Tipe & Kategori</th>
                        <th class="px-8 py-5 font-semibold w-1/3">Catatan</th>
                        <th class="px-8 py-5 font-semibold text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    
                    @forelse ($transactions as $trx)
                    <tr class="hover:bg-white/5 transition-colors duration-200 group">
                        
                        <td class="px-8 py-5 text-slate-400 group-hover:text-slate-300 whitespace-nowrap">
                            <div class="font-medium text-slate-300">{{ date('d M Y', strtotime($trx->date)) }}</div>
                            <div class="text-xs text-slate-500 mt-1">{{ date('l', strtotime($trx->date)) }}</div>
                        </td>
                        
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-lg {{ $trx->type == 'expense' ? 'bg-rose-500/10 text-rose-400' : 'bg-emerald-500/10 text-emerald-400' }}">
                                    @if($trx->type == 'expense')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                    @endif
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-300 border border-white/10">
                                    {{ $trx->category->name ?? 'Tanpa Kategori' }}
                                </span>
                            </div>
                        </td>
                        
                        <td class="px-8 py-5 text-slate-300 font-medium">
                            {{ $trx->note ?? '-' }}
                        </td>
                        
                        <td class="px-8 py-5 text-right whitespace-nowrap">
                            <span class="text-lg font-bold tracking-tight {{ $trx->type == 'expense' ? 'text-rose-400' : 'text-emerald-400' }}">
                                {{ $trx->type == 'expense' ? '- ' : '+ ' }} 
                                Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-16 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/5 mb-4">
                                <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-white mb-1">Belum Ada Transaksi</h3>
                            <p class="text-slate-500">Silakan tambahkan data transaksi keuangan Anda terlebih dahulu.</p>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
        
        <div class="px-8 py-4 border-t border-white/5 bg-white/[0.02] flex justify-between items-center text-sm text-slate-400">
            <span>Menampilkan total <strong>{{ $transactions->count() }}</strong> transaksi.</span>
        </div>
    </div>
@endsection