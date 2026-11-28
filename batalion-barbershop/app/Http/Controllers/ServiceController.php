<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function create()
    {
        return view('services.create');
    }
    
    // Menampilkan semua layanan
    public function index()
    {
        $services = Service::latest()->get();

        return view('services.index', compact('services'));
    }

    // Menyimpan layanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:100', 'unique:services,service_name'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    // Menampilkan detail layanan
    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    // Menampilkan form edit
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    // Memperbarui layanan
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'service_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('services', 'service_name')->ignore($service->id),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    // Menghapus layanan
    public function destroy(Service $service)
    {
        if ($service->transactionServices()->exists()) {
            return redirect()->route('services.index')
                ->with('error', 'Layanan sudah digunakan dalam transaksi dan tidak dapat dihapus.');
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
