<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = \App\Models\Barang::count();
        $totalSuppliers = \App\Models\Pemasok::count();
        
        // Calculate Total Stock Value (Price * Stock)
        $totalStockValue = \App\Models\Barang::sum(\DB::raw('price_per_unit * total_stock'));

        // Calculate Total Income (Stock OUT)
        $totalIncome = \App\Models\Transaksi::where('transaction_type', 'OUT')->sum('total_price');

        // Calculate Total Expenses (Stock IN)
        $totalExpenses = \App\Models\Transaksi::where('transaction_type', 'IN')->sum('total_price');

        $lowStockCount = \App\Models\Barang::whereColumn('total_stock', '<=', 'min_stock')->where('total_stock', '>', 0)->count();
        $outOfStockCount = \App\Models\Barang::where('total_stock', '<=', 0)->count();

        $recentTransactions = \App\Models\Transaksi::with('product')
            ->orderBy('transaction_date', 'desc')
            ->latest()
            ->take(5)
            ->get();

        // For the table, maybe just show all or paginate. Existing code showed all.
        $products = \App\Models\Barang::all(); 

        return view('dashboard', compact(
            'products', 
            'totalProducts', 
            'totalSuppliers', 
            'totalStockValue', 
            'totalIncome',
            'totalExpenses',
            'lowStockCount', 
            'outOfStockCount',
            'recentTransactions'
        ));
    }
}
