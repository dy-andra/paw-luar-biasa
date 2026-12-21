<?php

use App\Models\Commission;
use App\Models\Product;
use App\Models\Service;
use App\Models\Transaction;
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


Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/transactions', function (Request $request) {
        $query = Transaction::with([
            'capster:id,name',
            'createdBy:id,name',
        ]);

        if (Auth::user()->role === 'capster') {
            $query->where('capster_id', Auth::id());
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('status') && in_array($request->status, [
            'menunggu',
            'diproses',
            'selesai',
            'dibatalkan',
        ], true)) {
            $query->where('status', $request->status);
        }

        switch ($request->input('sort')) {
            case 'oldest':
                $query->orderBy('transaction_date', 'asc')->orderBy('id', 'asc');
                break;

            case 'total_desc':
                $query->orderByDesc('total')->orderByDesc('transaction_date')->orderByDesc('id');
                break;

            case 'total_asc':
                $query->orderBy('total')->orderByDesc('transaction_date')->orderByDesc('id');
                break;

            case 'invoice_asc':
                $query->orderBy('invoice_number', 'asc');
                break;

            case 'invoice_desc':
                $query->orderBy('invoice_number', 'desc');
                break;

            case 'latest':
            default:
                $query->orderBy('transaction_date', 'desc')->orderByDesc('id');
                break;
        }

        $data = $query->get()->map(fn ($transaction) => [
            'id' => $transaction->id,
            'invoice_number' => $transaction->invoice_number,
            'transaction_date' => optional($transaction->transaction_date)->toDateTimeString(),
            'capster' => $transaction->capster->name ?? null,
            'created_by' => $transaction->createdBy->name ?? null,
            'status' => $transaction->status,
            'payment_method' => $transaction->payment_method,
            'total' => $transaction->total,
        ]);

        return response()->json(['data' => $data]);
    });

    Route::get('/transactions/{id}', function (int $id) {
        $transaction = Transaction::with([
            'capster:id,name',
            'createdBy:id,name',
            'transactionServices.service:id,service_name',
            'transactionProducts.product:id,product_name',
        ])->find($id);

        if (!$transaction) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        if (Auth::user()->role === 'capster' && $transaction->capster_id !== Auth::id()) {
            return response()->json([
                'message' => 'Kamu tidak memiliki akses ke transaksi ini.',
            ], 403);
        }

        return response()->json([
            'data' => [
                'id' => $transaction->id,
                'invoice_number' => $transaction->invoice_number,
                'transaction_date' => optional($transaction->transaction_date)->toDateTimeString(),
                'capster' => $transaction->capster->name ?? null,
                'created_by' => $transaction->createdBy->name ?? null,
                'status' => $transaction->status,
                'payment_method' => $transaction->payment_method,
                'total' => $transaction->total,
                'services' => $transaction->transactionServices->map(fn ($item) => [
                    'id' => $item->id,
                    'service_name' => $item->service->service_name ?? null,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                ]),
                'products' => $transaction->transactionProducts->map(fn ($item) => [
                    'id' => $item->id,
                    'product_name' => $item->product->product_name ?? null,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                ]),
            ],
        ]);
    });
});