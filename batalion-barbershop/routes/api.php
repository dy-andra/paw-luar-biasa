<?php

use App\Models\Commission;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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


Route::get('/services', function () {
    $services = Service::where('is_active', true)
        ->orderBy('service_name')
        ->get(['id', 'service_name', 'description', 'price']);

    return response()->json(['data' => $services]);
});


Route::middleware(['web', 'auth'])->get('/commissions', function () {
    $query = Commission::with([
        'capster:id,name',
        'transactionService.transaction:id,invoice_number',
        'transactionService.service:id,service_name',
    ]);

    if (Auth::user()->role === 'capster') {
        $query->where('capster_id', Auth::id());
    }

    $data = $query->latest()->get()->map(fn ($commission) => [
        'id' => $commission->id,
        'capster' => $commission->capster->name,
        'invoice_number' => $commission->transactionService->transaction->invoice_number,
        'service' => $commission->transactionService->service->service_name,
        'quantity' => $commission->transactionService->quantity,
        'amount' => $commission->amount,
        'date' => $commission->created_at->toDateString(),
    ]);

    return response()->json(['data' => $data]);
});