<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function create()
    {
        return view('products.create');
    }

    // Menampilkan daftar produk

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('product_name', 'like', "%{$search}%");
        }

        // Filter stok (Langkah 1 - Commit 1)
        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->where('is_active', true)
                    ->whereColumn('stock', '<=', 'minimum_stock');
            } elseif ($request->stock_status === 'available') {
                $query->where('is_active', true)
                    ->where('stock', '>', 0);
            }
        }

            match ($request->sort) {
                'price_desc' => $query->orderBy('price', 'desc'),
                'price_asc'  => $query->orderBy('price', 'asc'),
                'name_asc'   => $query->orderBy('product_name', 'asc'),
                default      => $query->latest(),
            };

            $products = $query->get();

        return view('products.index', compact('products'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:100', Rule::unique('products', 'product_name')],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ], [
            'product_name.required' => 'Nama produk wajib diisi.',
            'product_name.unique'   => 'Nama produk sudah terdaftar.',
            'price.required'        => 'Harga produk wajib diisi.',
            'price.numeric'         => 'Harga produk harus berupa angka.',
            'price.min'             => 'Harga produk tidak boleh kurang dari 0.',
            'stock.required'        => 'Stok awal wajib diisi.',
            'stock.integer'         => 'Stok awal harus berupa angka bulat.',
            'stock.min'             => 'Stok awal tidak boleh kurang dari 0.',
            'minimum_stock.required'=> 'Minimum stok wajib diisi.',
            'minimum_stock.integer' => 'Minimum stok harus berupa angka bulat.',
            'minimum_stock.min'     => 'Minimum stok tidak boleh kurang dari 0.',
            'is_active.required'    => 'Status produk wajib dipilih.',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan detail produk
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // Menampilkan form edit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Memperbarui produk  
   public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'product_name')->ignore($product->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        if ($product->transactionProducts()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk sudah digunakan dalam transaksi dan tidak dapat dihapus.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
