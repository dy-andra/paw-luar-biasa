<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCommission;
use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $validated = $request->validate([
            'commission_amount' => ['required', 'numeric', 'min:0'],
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

    // Menampilkan riwayat komisi
    public function index()
    {
        $query = Commission::with([
            'capster',
            'transactionService.transaction',
            'transactionService.service',
        ]);

        // Capster hanya melihat komisinya sendiri
        if (Auth::user()->role === 'capster') {
            $query->where('capster_id', Auth::id());
        }

        $commissions = $query->latest()->get();

        return view('commissions.index', compact('commissions'));
    }
}
