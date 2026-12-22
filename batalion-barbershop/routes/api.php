<?php

use App\Models\Commission;
use App\Models\Product;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'tab.auth'])->get('/products/{product}', function (Product $product) {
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

Route::middleware(['web', 'tab.auth'])->get('/products/{product}', function (Product $product) {
    return response()->json([
        'data' => $product,
    ]);
});

Route::middleware(['web', 'tab.auth'])->get('/services', function (){
    $services = Service::where('is_active', true)
        ->orderBy('service_name')
        ->get(['id', 'service_name', 'description', 'price']);

    return response()->json(['data' => $services]);
});

Route::middleware(['web', 'tab.auth'])->get('/commissions', function () {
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

$formatTransactionSummary = static function (Transaction $transaction): array {
    return [
        'id' => $transaction->id,
        'invoice_number' => $transaction->invoice_number,
        'transaction_date' => optional($transaction->transaction_date)->toDateTimeString(),
        'capster' => $transaction->capster->name ?? null,
        'created_by' => $transaction->createdBy->name ?? null,
        'status' => $transaction->status,
        'payment_method' => $transaction->payment_method,
        'total' => $transaction->total,
    ];
};

$formatTransactionDetail = static function (Transaction $transaction) use ($formatTransactionSummary): array {
    return array_merge($formatTransactionSummary($transaction), [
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
    ]);
};

// Logika data dan response Dashboard Summary
$buildDashboardSummary = static function (Request $request): array {
    $user = Auth::user();
    $today = now()->toDateString();

    $period = $request->query('period', 'today');

    if (!in_array($period, ['today', 'week', 'month'], true)) {
        $period = 'today';
    }

    $startDate = match ($period) {
        'today' => now()->startOfDay(),
        'week' => now()->startOfWeek(),
        'month' => now()->startOfMonth(),
    };

    $endDate = match ($period) {
        'today' => now()->endOfDay(),
        'week' => now()->endOfWeek(),
        'month' => now()->endOfMonth(),
    };

    $todayTransactionsQuery = Transaction::whereDate('transaction_date', $today)
        ->where('status', '!=', 'dibatalkan');

    $todayRevenueQuery = Transaction::whereDate('transaction_date', $today)
        ->where('status', 'selesai');

    $periodRevenueQuery = Transaction::where('status', 'selesai')
        ->whereBetween('transaction_date', [$startDate, $endDate]);

    $completedTransactionsQuery = Transaction::where('status', 'selesai')
        ->whereBetween('transaction_date', [$startDate, $endDate]);

    if ($user->role === 'capster') {
        $todayTransactionsQuery->where('capster_id', $user->id);
        $todayRevenueQuery->where('capster_id', $user->id);
        $periodRevenueQuery->where('capster_id', $user->id);
        $completedTransactionsQuery->where('capster_id', $user->id);
    }

    $summary = [
        'role' => $user->role,
        'period' => $period,
        'today_transactions' => $todayTransactionsQuery->count(),
        'today_revenue' => $todayRevenueQuery->sum('total'),
        'period_revenue' => $periodRevenueQuery->sum('total'),
        'period_completed_transactions' => $completedTransactionsQuery->count(),
    ];

    if ($user->role === 'owner') {
        $summary['total_services'] = Service::where('is_active', true)->count();

        $summary['total_products'] = Product::where('is_active', true)->count();

        $summary['low_stock_products'] = Product::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->where('is_active', true)->count();

        $summary['total_employees'] = User::where('role', 'capster')
            ->where('is_active', true)
            ->count();
    } else {
        $summary['my_commissions'] = Commission::where('capster_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
    }

    return $summary;
};

Route::middleware(['web', 'tab.auth'])->group(function () use (
    $formatTransactionSummary,
    $formatTransactionDetail,
    $buildDashboardSummary
) {
    Route::get('/dashboard-summary', function (Request $request) use ($buildDashboardSummary) {
    return response()->json([
        'data' => $buildDashboardSummary($request),
    ]);
});
    Route::get('/transactions', function (Request $request) use ($formatTransactionSummary) {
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

        $data = $query->get()->map($formatTransactionSummary);

        return response()->json(['data' => $data]);
    });

    Route::get('/transactions/{id}', function (int $id) use ($formatTransactionDetail) {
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
            'data' => $formatTransactionDetail($transaction),
        ]);
    });

    Route::get('/employees', function (Request $request) {
        if (Auth::user()->role !== 'owner') {
            return response()->json([
                'message' => 'Kamu tidak memiliki akses ke data karyawan.',
            ], 403);
        }

        $query = User::query()->select(['id', 'name', 'email', 'role', 'created_at']);

        if ($request->filled('role') && in_array($request->role, ['owner', 'capster'], true)) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $employees = $query->orderBy('name')->get();

        return response()->json(['data' => $employees]);
    });

    Route::get('/employees/{id}', function (int $id) {
        if (Auth::user()->role !== 'owner' && Auth::id() !== $id) {
            return response()->json([
                'message' => 'Kamu tidak memiliki akses ke data karyawan ini.',
            ], 403);
        }

        $employee = User::select(['id', 'name', 'email', 'role', 'created_at'])->find($id);

        if (!$employee) {
            return response()->json([
                'message' => 'Karyawan tidak ditemukan.',
            ], 404);
        }

        return response()->json(['data' => $employee]);
    });
});
