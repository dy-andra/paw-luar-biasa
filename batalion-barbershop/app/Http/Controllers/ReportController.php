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

        $headers = [
            'No. Invoice',
            'Tanggal',
            'Capster',
            'Dibuat Oleh',
            'Metode Pembayaran',
            'Total',
            'Status',
        ];

        $rows = $transactions->map(function ($transaction) {
            $formattedDate = optional($transaction->transaction_date)->format('d-m-Y H:i') ?? '-';

            return [
                $transaction->invoice_number ?? '-',
                $formattedDate,
                $transaction->capster->name ?? '-',
                $transaction->createdBy->name ?? '-',
                strtoupper($transaction->payment_method ?? '-'),
                (int) ($transaction->total ?? 0),
                ucfirst($transaction->status ?? '-'),
            ];
        })->all();

        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($startDate, $endDate, $headers, $rows) {
            $this->renderExportTable(
                'Laporan Penjualan',
                $startDate,
                $endDate,
                $headers,
                $rows
            );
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

        $headers = [
            'Tanggal',
            'Produk',
            'Tipe',
            'Jumlah',
            'Dicatat Oleh',
            'Catatan',
        ];

        $rows = $movements->map(function ($movement) {
            $formattedDate = optional($movement->movement_date)->format('d-m-Y H:i') ?? '-';

            return [
                $formattedDate,
                $movement->product->product_name ?? '-',
                $movement->movement_type === 'in' ? 'Masuk' : 'Keluar',
                (int) ($movement->quantity ?? 0),
                $movement->createdBy->name ?? '-',
                $movement->notes ?? '-',
            ];
        })->all();

        $filename = 'laporan-stok-' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($startDate, $endDate, $headers, $rows) {
            $this->renderExportTable(
                'Laporan Stok',
                $startDate,
                $endDate,
                $headers,
                $rows
            );
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    // Render tabel ekspor dengan gaya border dan escaping aman
    private function renderExportTable(
        string $title,
        string $startDate,
        string $endDate,
        array $headers,
        array $rows
    ): void {
        echo '<style>
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #000000; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
            </style>';

        echo '<p><strong>' . e($title) . '</strong> (Periode: ' . e($startDate) . ' s/d ' . e($endDate) . ')</p>';

        echo '<table><thead><tr>';
        foreach ($headers as $header) {
            echo '<th>' . e($header) . '</th>';
        }
        echo '</tr></thead><tbody>';

        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($row as $cell) {
                echo '<td>' . e((string) $cell) . '</td>';
            }
            echo '</tr>';
        }

        echo '</tbody></table>';
    }
}