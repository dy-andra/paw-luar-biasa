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

        return response()->streamDownload(function () use ($transactions, $startDate, $endDate) {
            echo '<style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #000000; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; font-weight: bold; }
                </style>';

            echo '<p><strong>Laporan Penjualan</strong> (Periode: ' . e($startDate) . ' s/d ' . e($endDate) . ')</p>';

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
                $formattedDate = optional($transaction->transaction_date)->format('d-m-Y H:i') ?? '-';

                echo '<tr>
                        <td>' . e($transaction->invoice_number ?? '-') . '</td>
                        <td>' . e($formattedDate) . '</td>
                        <td>' . e($transaction->capster->name ?? '-') . '</td>
                        <td>' . e($transaction->createdBy->name ?? '-') . '</td>
                        <td>' . e(strtoupper($transaction->payment_method ?? '-')) . '</td>
                        <td>' . e((int) ($transaction->total ?? 0)) . '</td>
                        <td>' . e(ucfirst($transaction->status ?? '-')) . '</td>
                    </tr>';
            }

            echo '</tbody>
                </table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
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

        return response()->streamDownload(function () use ($movements, $startDate, $endDate) {
            echo '<style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #000000; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; font-weight: bold; }
                </style>';

            echo '<p><strong>Laporan Stok</strong> (Periode: ' . e($startDate) . ' s/d ' . e($endDate) . ')</p>';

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
                $formattedDate = optional($movement->movement_date)->format('d-m-Y H:i') ?? '-';

                echo '<tr>
                        <td>' . e($formattedDate) . '</td>
                        <td>' . e($movement->product->product_name ?? '-') . '</td>
                        <td>' . e($movement->movement_type === 'in' ? 'Masuk' : 'Keluar') . '</td>
                        <td>' . e((int) ($movement->quantity ?? 0)) . '</td>
                        <td>' . e($movement->createdBy->name ?? '-') . '</td>
                        <td>' . e($movement->notes ?? '-') . '</td>
                    </tr>';
            }

            echo '</tbody>
                </table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}