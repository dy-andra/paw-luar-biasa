<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/products', function (Request $request) {
    $query = Product::query();

    if ($request->filled('search')) {
        $query->where('product_name', 'like', '%' . $request->search . '%');
    }

    if ($request->stock_status === 'low') {
        $query->where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock');
    } elseif ($request->stock_status === 'available') {
        $query->where('is_active', true)
            ->where('stock', '>', 0);
    }

    return response()->json([
        'data' => $query->latest()->get(),
    ]);
});

Route::get('/products/{product}', function (Product $product) {
    return response()->json([
        'data' => $product,
    ]);
});