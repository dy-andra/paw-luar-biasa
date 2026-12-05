<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Commission;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    // Menampilkan laporan transaksi
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $query = Transaction::with(['capster', 'createdBy'])
            ->where('status', 'selesai');

        // Capster hanya melihat transaksi yang ditanganinya
        if (auth()->user()->role === 'capster') {
            $query->where('capster_id', auth()->id());
        }

        if (!empty($validated['start_date'])) {
            $query->whereDate('transaction_date', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('transaction_date', '<=', $validated['end_date']);
        }

        $transactions = $query->latest('transaction_date')->get();

        $totalRevenue = $transactions->sum('total');
        $totalTransactions = $transactions->count();

        $commissionQuery = Commission::whereHas(
            'transactionService.transaction',
            function ($query) use ($validated) {
                $query->where('status', 'selesai');

                if (!empty($validated['start_date'])) {
                    $query->whereDate('transaction_date', '>=', $validated['start_date']);
                }

                if (!empty($validated['end_date'])) {
                    $query->whereDate('transaction_date', '<=', $validated['end_date']);
                }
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
            'totalCommission'
        ));
    }

    // Mengekspor laporan transaksi ke Excel dengan garis tabel otomatis
    public function exportCsv(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $query = Transaction::with(['capster', 'createdBy'])
            ->where('status', 'selesai');

        // Capster hanya bisa mengekspor transaksi miliknya
        if (auth()->user()->role === 'capster') {
            $query->where('capster_id', auth()->id());
        }

        if (!empty($validated['start_date'])) {
            $query->whereDate('transaction_date', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('transaction_date', '<=', $validated['end_date']);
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
}