<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Commission;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
        // Menampilkan laporan transaksi
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $query = Transaction::with(['capster', 'createdBy'])
            ->where('status', 'selesai')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        // Capster hanya melihat transaksi yang ditanganinya
        if (auth()->user()->role === 'capster') {
            $query->where('capster_id', auth()->id());
        }

        $transactions = $query->latest('transaction_date')->get();

        $totalRevenue = $transactions->sum('total');
        $totalTransactions = $transactions->count();

        $commissionQuery = Commission::whereHas(
            'transactionService.transaction',
            function ($query) use ($startDate, $endDate) {
                $query->where('status', 'selesai')
                    ->whereDate('transaction_date', '>=', $startDate)
                    ->whereDate('transaction_date', '<=', $endDate);
            }
        );

        if (auth()->user()->role === 'capster') {
            $commissionQuery->where('capster_id', auth()->id());
        }

        $totalCommission = $commissionQuery->sum('amount');

        return view('reports.index', compact(
            'transactions',
            'totalRevenue',
            'totalTransactions',
            'totalCommission',
            'startDate',
            'endDate'
        ));
    }

        // Mengekspor laporan transaksi ke Excel dengan garis tabel otomatis
    public function exportCsv(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $query = Transaction::with(['capster', 'createdBy'])
            ->where('status', 'selesai')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        // Capster hanya bisa mengekspor transaksi miliknya
        if (auth()->user()->role === 'capster') {
            $query->where('capster_id', auth()->id());
        }

        $transactions = $query->latest('transaction_date')->get();

        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($transactions) {
            // Style CSS agar tabel otomatis memiliki border/garis kotak
            echo '<style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #000000; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; font-weight: bold; }
                </style>';

            echo '<table>
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Capster</th>
                            <th>Dibuat Oleh</th>
                            <th>Metode Pembayaran</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>';

            foreach ($transactions as $transaction) {
                echo '<tr>
                        <td>' . $transaction->invoice_number . '</td>
                        <td>' . $transaction->transaction_date->format('d-m-Y H:i') . '</td>
                        <td>' . ($transaction->capster->name ?? '-') . '</td>
                        <td>' . ($transaction->createdBy->name ?? '-') . '</td>
                        <td>' . strtoupper($transaction->payment_method ?? '-') . '</td>
                        <td>' . $transaction->total . '</td>
                        <td>' . ucfirst($transaction->status) . '</td>
                    </tr>';
            }

            echo '</tbody>
                </table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
        ]);
    }

        // Kalau tanggal kosong, default ke hari ini
    private function resolveDates(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $today = now()->toDateString();

        return [
            $validated['start_date'] ?? $today,
            $validated['end_date'] ?? $today,
        ];
    }
        
    // Menampilkan laporan stok
    public function stock(Request $request)
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $movements = StockMovement::with(['product', 'createdBy'])
            ->whereDate('movement_date', '>=', $startDate)
            ->whereDate('movement_date', '<=', $endDate)
            ->latest('movement_date')
            ->get();

        $totalIn = $movements->where('movement_type', 'in')->sum('quantity');
        $totalOut = $movements->where('movement_type', 'out')->sum('quantity');
        $totalMovements = $movements->count();

        return view('reports.stock', compact(
            'movements',
            'totalIn',
            'totalOut',
            'totalMovements',
            'startDate',
            'endDate'
        ));
    }

    // Mengekspor laporan stok ke Excel dengan garis tabel otomatis
    public function exportStockCsv(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDates($request);

        $movements = StockMovement::with(['product', 'createdBy'])
            ->whereDate('movement_date', '>=', $startDate)
            ->whereDate('movement_date', '<=', $endDate)
            ->latest('movement_date')
            ->get();

        $filename = 'laporan-stok-' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($movements) {
            echo '<style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #000000; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; font-weight: bold; }
                </style>';

            echo '<table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Dicatat Oleh</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>';

            foreach ($movements as $movement) {
                echo '<tr>
                        <td>' . $movement->movement_date->format('d-m-Y H:i') . '</td>
                        <td>' . e($movement->product->product_name ?? '-') . '</td>
                        <td>' . ($movement->movement_type === 'in' ? 'Masuk' : 'Keluar') . '</td>
                        <td>' . $movement->quantity . '</td>
                        <td>' . e($movement->createdBy->name ?? '-') . '</td>
                        <td>' . e($movement->notes ?? '-') . '</td>
                    </tr>';
            }

            echo '</tbody>
                </table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
        ]);
    }
}