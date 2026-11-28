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

    // Mengekspor laporan transaksi ke CSV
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

        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No. Invoice',
                'Tanggal',
                'Capster',
                'Dibuat Oleh',
                'Metode Pembayaran',
                'Total',
                'Status',
            ], ';');

            foreach ($transactions as $transaction) {
                fputcsv($handle, [
                    $transaction->invoice_number,
                    $transaction->transaction_date->format('d-m-Y H:i'),
                    $transaction->capster->name,
                    $transaction->createdBy->name,
                    strtoupper($transaction->payment_method ?? '-'),
                    $transaction->total,
                    ucfirst($transaction->status),
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
