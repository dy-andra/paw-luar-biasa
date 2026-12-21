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

        $revenueQuery = Transaction::where('status', 'selesai')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        $completedTransactionsQuery = Transaction::where('status', 'selesai')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        $recentTransactionsQuery = Transaction::with(['capster', 'createdBy'])
            ->latest();

        $todayTransactionsQuery = Transaction::whereDate('transaction_date', $today)
            ->where('status', '!=', 'dibatalkan');

        $todayRevenueQuery = Transaction::whereDate('transaction_date', $today)
            ->where('status', 'selesai');

        if ($user->role === 'capster') {
            $revenueQuery->where('capster_id', $user->id);
            $completedTransactionsQuery->where('capster_id', $user->id);
            $recentTransactionsQuery->where('capster_id', $user->id);
            $todayTransactionsQuery->where('capster_id', $user->id);
            $todayRevenueQuery->where('capster_id', $user->id);
        }

        $data = [
            'todayTransactions' => $todayTransactionsQuery->count(),
            'todayRevenue' => $todayRevenueQuery->sum('total'),
            'selectedPeriod' => $period,
            'periodRevenue' => $revenueQuery->sum('total'),
            'periodCompletedTransactions' => $completedTransactionsQuery->count(),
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

        $data['myCompletedServices'] = $data['periodCompletedTransactions'];

        return view('dashboard.capster', $data);
    }
}
