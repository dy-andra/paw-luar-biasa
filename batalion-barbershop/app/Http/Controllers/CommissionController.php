<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCommission;
use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\Rule;

class CommissionController extends Controller
{
    // Menampilkan pengaturan komisi untuk Owner
    public function settings()
    {
        $services = Service::with('serviceCommission')->get();

        return view('commissions.settings', compact('services'));
    }

        // Menyimpan atau memperbarui nominal komisi
    public function updateSettings(Request $request, Service $service)
    {
        $maxCommission = (int) $service->price;

        // Pakai error bag per layanan supaya error muncul di baris yang benar
        $validated = $request->validateWithBag('service_' . $service->id, [
            'commission_amount' => ['required', 'numeric', 'min:0', 'max:' . $maxCommission],
        ], [
            'commission_amount.required' => 'Nominal komisi wajib diisi.',
            'commission_amount.numeric' => 'Nominal komisi harus berupa angka.',
            'commission_amount.min' => 'Nominal komisi tidak boleh kurang dari 0.',
            'commission_amount.max' => 'Komisi tidak boleh melebihi harga layanan (Rp '
                . number_format($maxCommission, 0, ',', '.') . ').',
        ]);

        ServiceCommission::updateOrCreate(
            ['service_id' => $service->id],
            [
                'commission_amount' => $validated['commission_amount'],
                'updated_by' => Auth::id(),
                'updated_at' => now(),
            ]
        );

        return redirect()->route('commissions.settings')
            ->with('success', 'Pengaturan komisi berhasil diperbarui.');
    }

    // Menampilkan riwayat komisi (dengan filter capster, bulan, dan sorting)
    public function index(Request $request)
    {
        $validated = $request->validate([
            'capster_id' => ['nullable', 'integer'],
            'month' => ['nullable', 'date_format:Y-m'],
            'sort' => ['nullable', Rule::in(['terbaru', 'tertinggi', 'terendah'])],
        ], [
            'capster_id.integer' => 'Capster tidak valid.',
            'month.date_format' => 'Format bulan tidak valid.',
            'sort.in' => 'Pilihan urutan tidak valid.',
        ]);

        $user = Auth::user();

        $query = Commission::with([
            'capster',
            'transactionService.transaction',
            'transactionService.service',
        ]);

        // Capster hanya melihat komisinya sendiri, Owner bisa filter per capster
        if ($user->role === 'capster') {
            $query->where('capster_id', $user->id);
        } elseif (!empty($validated['capster_id'])) {
            $query->where('capster_id', $validated['capster_id']);
        }

        if (!empty($validated['month'])) {
            [$year, $month] = explode('-', $validated['month']);

            $query->whereYear('created_at', $year)
                ->whereMonth('created_at', $month);
        }

        match ($validated['sort'] ?? 'terbaru') {
            'tertinggi' => $query->orderByDesc('amount')->latest(),
            'terendah' => $query->orderBy('amount')->latest(),
            default => $query->latest(),
        };

        $commissions = $query->get();
        $totalAmount = $commissions->sum('amount');

        // Daftar capster yang punya komisi (untuk dropdown filter Owner)
        $capsters = $user->role === 'owner'
            ? User::withTrashed()->whereIn('id', Commission::select('capster_id'))->orderBy('name')->get()
            : collect();

        return view('commissions.index', compact('commissions', 'capsters', 'totalAmount'));
    }
}
