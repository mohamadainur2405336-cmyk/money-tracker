<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('transactions.create', compact('categories'));
    }

    public function index()
    {
        $transactions = Transaction::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

            public function dashboard()
    {
        $income = \App\Models\Transaction::where('user_id', auth()->id())
            ->where('type','income')
            ->sum('amount');

        $expense = \App\Models\Transaction::where('user_id', auth()->id())
            ->where('type','expense')
            ->sum('amount');

        $balance = $income - $expense;

        $categoryData = \App\Models\Transaction::selectRaw('categories.name as category, SUM(transactions.amount) as total')
            ->join('categories','transactions.category_id','=','categories.id')
            ->where('transactions.user_id', auth()->id())
            ->where('transactions.type','expense')
            ->groupBy('categories.name')
            ->get();

        $recentTransactions = \App\Models\Transaction::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'income',
            'expense',
            'balance',
            'categoryData',
            'recentTransactions'
        ));
    }

    // Tambahkan fungsi ini untuk membuka halaman Analitik
    public function analytics()
    {
        return view('analytics.index');
    }

    // Tambahkan fungsi ini untuk membuka halaman Kategori
    public function categories()
    {
        return view('categories.index');
    }

    public function budgets()
    {
        return view('budgets.index');
    }

    public function settings()
    {
        return view('settings.index');
    }


    public function store(Request $request)
    {
        Transaction::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'type' => $request->type,
            'amount' => $request->amount,
            'date' => $request->date,
            'note' => $request->note
        ]);

        return redirect('/transactions')->with('success','Transaksi berhasil disimpan');
    }
}