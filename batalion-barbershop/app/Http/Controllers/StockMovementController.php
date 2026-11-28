<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    // Menampilkan riwayat pergerakan stok
    public function index()
    {
        $movements = StockMovement::with(['product', 'createdBy'])
            ->latest('movement_date')
            ->get();

        return view('stock-movements.index', compact('movements'));
    }

    // Menampilkan form pencatatan stok
    public function create()
    {
        $products = Product::where('is_active', true)->get();

        return view('stock-movements.create', compact('products'));
    }

    // Menyimpan pergerakan stok
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'movement_type' => ['required', Rule::in(['in', 'out'])],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk sudah tidak aktif.',
                ]);
            }

            if (
                $validated['movement_type'] === 'out' &&
                $product->stock < $validated['quantity']
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah stok keluar melebihi stok yang tersedia.',
                ]);
            }

            if ($validated['movement_type'] === 'in') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }

            StockMovement::create([
                'product_id' => $product->id,
                'transaction_product_id' => null,
                'created_by' => Auth::id(),
                'movement_type' => $validated['movement_type'],
                'quantity' => $validated['quantity'],
                'movement_date' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('stock-movements.index')
            ->with('success', 'Pergerakan stok berhasil dicatat.');
    }
}
