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
    
   // Menampilkan semua layanan (dengan search, filter harga, dan sorting)
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:' . (float) $request->input('min_price', 0)],
            'sort' => ['nullable', Rule::in(['terbaru', 'termahal', 'termurah', 'nama_az'])],
        ], [
            'min_price.numeric' => 'Harga minimum harus berupa angka.',
            'min_price.min' => 'Harga minimum tidak boleh kurang dari 0.',
            'max_price.numeric' => 'Harga maksimum harus berupa angka.',
            'max_price.min' => 'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
            'sort.in' => 'Pilihan urutan tidak valid.',
        ]);

        $query = Service::query();

        if (!empty($validated['search'])) {
            $query->where('service_name', 'like', '%' . $validated['search'] . '%');
        }

        if (isset($validated['min_price'])) {
            $query->where('price', '>=', $validated['min_price']);
        }

        if (isset($validated['max_price'])) {
            $query->where('price', '<=', $validated['max_price']);
        }

        match ($validated['sort'] ?? 'terbaru') {
            'termahal' => $query->orderByDesc('price'),
            'termurah' => $query->orderBy('price'),
            'nama_az' => $query->orderBy('service_name'),
            default => $query->latest(),
        };

        $services = $query->get();

        return view('services.index', compact('services'));
    }

    // Menyimpan layanan baru
   // Menyimpan layanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:100', 'unique:services,service_name'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'is_active' => ['required', 'boolean'],
        ], $this->validationMessages());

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
            'price' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'is_active' => ['required', 'boolean'],
        ], $this->validationMessages());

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
    // Pesan error validasi layanan (bahasa Indonesia)
    private function validationMessages(): array
    {
        return [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'service_name.max' => 'Nama layanan maksimal 100 karakter.',
            'service_name.unique' => 'Nama layanan sudah digunakan.',
            'price.required' => 'Harga layanan wajib diisi.',
            'price.numeric' => 'Harga layanan harus berupa angka.',
            'price.min' => 'Harga layanan minimal Rp 1.',
            'price.max' => 'Harga layanan maksimal Rp 9.999.999.999.',
            'is_active.required' => 'Status layanan wajib dipilih.',
            'is_active.boolean' => 'Status layanan tidak valid.',
        ];
    }
}
