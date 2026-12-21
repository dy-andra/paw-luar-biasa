<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Service;
use App\Models\Product;
use App\Models\Commission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = now()->toDateString();

        $period = $request->query('period', 'today');

        if (!in_array($period, ['today', 'week', 'month'])) {
            $period = 'today';
        }

        $revenueQuery = Transaction::where('status', 'selesai');

        if ($period === 'today') {
            $revenueQuery->whereDate('transaction_date', $today);
        } elseif ($period === 'week') {
            $revenueQuery->whereBetween('transaction_date', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ]);
        } elseif ($period === 'month') {
            $revenueQuery->whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year);
        }

        $recentTransactionsQuery = Transaction::with(['capster', 'createdBy'])
            ->latest();

        $todayTransactionsQuery = Transaction::whereDate('transaction_date', $today)
            ->where('status', '!=', 'dibatalkan');

        $todayRevenueQuery = Transaction::whereDate('transaction_date', $today)
            ->where('status', 'selesai');

        if ($user->role === 'capster') {
            $recentTransactionsQuery->where('capster_id', $user->id);
            $todayTransactionsQuery->where('capster_id', $user->id);
            $todayRevenueQuery->where('capster_id', $user->id);
            $revenueQuery->where('capster_id', $user->id);
        }

        $data = [
            'todayTransactions' => $todayTransactionsQuery->count(),
            'todayRevenue' => $todayRevenueQuery->sum('total'),
            'selectedPeriod' => $period,
            'periodRevenue' => $revenueQuery->sum('total'),
            'recentTransactions' => $recentTransactionsQuery->take(5)->get(),
        ];

        if ($user->role === 'owner') {
            $data['totalServices'] = Service::where('is_active', true)->count();

            $data['totalProducts'] = Product::where('is_active', true)->count();

            $data['lowStockProducts'] = Product::whereColumn(
                'stock',
                '<=',
                'minimum_stock'
            )->where('is_active', true)->get();

            $data['totalEmployees'] = \App\Models\User::where('role', 'capster')
                ->where('is_active', true)
                ->count();

            return view('dashboard.owner', $data);
        }

        $data['myCommissions'] = Commission::where('capster_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $data['myCompletedServices'] = Transaction::where('capster_id', $user->id)
            ->where('status', 'selesai')
            ->whereDate('transaction_date', $today)
            ->count();

        return view('dashboard.capster', $data);
    }
}
