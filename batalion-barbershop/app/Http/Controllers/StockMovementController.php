<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    // Menampilkan daftar pergerakan stok
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'createdBy']);

        // Filter jenis mutasi (Masuk: 'in', Keluar: 'out')
        if ($request->filled('movement_type') && in_array($request->movement_type, ['in', 'out'], true)) {
            $query->where('movement_type', $request->movement_type);
        }

        // Sorting berdasarkan tanggal mutasi (movement_date)
        switch ($request->input('sort')) {
            case 'oldest':
                $query->orderBy('movement_date', 'asc')->orderBy('id', 'asc');
                break;

            case 'latest':
            default:
                $query->orderBy('movement_date', 'desc')->orderByDesc('id');
                break;
        }

        $movements = $query->get();

        return view('stock-movements.index', compact('movements'));
    }

    // Menampilkan form catat pergerakan stok
    public function create()
    {
        $products = Product::where('is_active', true)->get();

        return view('stock-movements.create', compact('products'));
    }

    // Menyimpan pergerakan stok baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'movement_type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            // Harga wajib diisi HANYA JIKA movement_type bernilai 'in' (stok masuk)
            'price' => ['required_if:movement_type,in', 'nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk yang dipilih tidak valid.',
            'movement_type.required' => 'Jenis pergerakan wajib dipilih.',
            'movement_type.in' => 'Jenis pergerakan tidak valid.',
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa angka.',
            'quantity.min' => 'Jumlah minimal adalah 1.',
            'price.required_if' => 'Harga beli/satuan wajib diisi untuk stok masuk.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga minimal adalah 0.',
        ]);

        return DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Jika stok keluar, pastikan stok produk mencukupi
            if ($validated['movement_type'] === 'out' && $product->stock < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi. Stok saat ini: {$product->stock}.",
                ]);
            }

            // Update stok produk berdasarkan jenis pergerakan
            if ($validated['movement_type'] === 'in') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }

            // Simpan data pergerakan stok ke database
            StockMovement::create([
                'product_id' => $product->id,
                'created_by' => Auth::id(),
                'movement_type' => $validated['movement_type'],
                'quantity' => $validated['quantity'],
                'price' => $validated['movement_type'] === 'in' ? $validated['price'] : null,
                'movement_date' => now(),
                'notes' => $validated['notes'],
            ]);

            return redirect()->route('stock-movements.index')
                ->with('success', 'Pergerakan stok berhasil dicatat.');
        });
    }
}