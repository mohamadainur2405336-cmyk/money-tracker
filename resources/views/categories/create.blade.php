@extends('layouts.app')

@section('title', 'Tambah Kategori - MoneyTracker')

@section('content')
    <div class="max-w-2xl mx-auto">
        
        <div class="mb-10 opacity-0 animate-fade-in-up">
            <a href="{{ url('/categories') }}" class="text-slate-400 hover:text-white flex items-center gap-2 mb-4 transition-colors w-fit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Tambah Kategori</h1>
            <p class="text-slate-400 text-sm mt-2">Buat kategori baru untuk mengelompokkan transaksi Anda.</p>
        </div>

        <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl border border-white/5 p-8 shadow-xl opacity-0 animate-fade-in-up" style="animation-delay: 100ms;">
            <form action="{{ action([\App\Http\Controllers\CategoryController::class, 'store']) }}" method="POST">
                @csrf

                <div class="mb-8">
                    <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Nama Kategori</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        </div>
                        <input type="text" name="name" id="name" required placeholder="Contoh: Belanja Bulanan, Tagihan, Hiburan..." 
                            class="w-full bg-slate-950/50 border border-white/10 rounded-xl pl-12 pr-4 py-3.5 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300">
                    </div>
                    @error('name')
                        <p class="text-rose-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-4 border-t border-white/10 pt-6 mt-6">
                    <a href="{{ url('/categories') }}" class="px-6 py-3 rounded-xl font-bold text-slate-300 hover:bg-white/5 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-500 hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] active:scale-95 transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Kategori
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection