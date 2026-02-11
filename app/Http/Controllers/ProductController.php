<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = \App\Models\Barang::paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = ['Electronics', 'Accessories', 'Furniture', 'Stationery', 'Others'];
        $units = ['Unit', 'Pcs', 'Kg', 'Box', 'Pac', 'Set', 'Rim'];
        $suppliers = \App\Models\Pemasok::all();
        return view('products.create', compact('categories', 'units', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unit_of_measure' => 'required|string|max:50',
            'price_per_unit' => 'required|numeric|min:0',
            'selling_price' => 'numeric|min:0|nullable',
            'total_stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        \App\Models\Barang::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $categories = ['Electronics', 'Accessories', 'Furniture', 'Stationery', 'Others'];
        $units = ['Unit', 'Pcs', 'Kg', 'Box', 'Pac', 'Set', 'Rim'];
        $product = \App\Models\Barang::findOrFail($id);
        $suppliers = \App\Models\Pemasok::all();
        return view('products.edit', compact('product', 'categories', 'units', 'suppliers'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unit_of_measure' => 'required|string|max:50',
            'price_per_unit' => 'required|numeric|min:0',
            'selling_price' => 'numeric|min:0|nullable',
            'total_stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        $product = \App\Models\Barang::findOrFail($id);
        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(string $id)
    {
        $product = \App\Models\Barang::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
