<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = \App\Models\Transaksi::with(['product', 'supplier'])->orderBy('transaction_date', 'desc')->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = \App\Models\Barang::all();
        $suppliers = \App\Models\Pemasok::all();
        return view('transactions.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_date' => 'required|date',
            'transaction_type' => 'required|in:IN,OUT',
            'product_id' => 'required|exists:barangs,id',
            'supplier_id' => 'nullable|exists:pemasoks,id',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
        ]);

        $product = \App\Models\Barang::findOrFail($validated['product_id']);

        if ($validated['transaction_type'] == 'IN') {
             $product->increment('total_stock', $validated['quantity']);
        } else {
             // OUT
             if ($product->total_stock < $validated['quantity']) {
                return back()->withErrors(['quantity' => 'Insufficient stock for this transaction. Available: ' . $product->total_stock])->withInput();
            }
            $product->decrement('total_stock', $validated['quantity']);
        }

        \App\Models\Transaksi::create($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaction recorded and stock updated successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        // Transactions usually shouldn't be edited directly to maintain audit trail, 
        // or it requires complex logic to revert stock changes. 
        // For this simple system, I'll update it to just redirect or show error for now, 
        // or leave empty to rely on routes not having edit/update if restricted.
        // But resource route creates them. I will leave them empty or redirect.
        return redirect()->route('transactions.index')->with('error', 'Transactions cannot be edited. Please delete and recreate if necessary.'); 
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        // Allowing delete but need to reverse stock impact? 
        // For simplicity in this request, I'll just delete the record or maybe reverse stock.
        // Let's implement stock reversal for correctness.
        
        $transaction = \App\Models\Transaksi::findOrFail($id);
        $product = $transaction->product;

        if ($transaction->transaction_type == 'OUT') {
            $product->increment('total_stock', $transaction->quantity);
        } else {
             if ($product->total_stock < $transaction->quantity) {
                return back()->with('error', 'Cannot delete purchase. Current stock is lower than purchased quantity (already sold?).');
            }
            $product->decrement('total_stock', $transaction->quantity);
        }

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted and stock reversed.');
    }
}
