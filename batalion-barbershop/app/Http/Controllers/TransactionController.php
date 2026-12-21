<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionService;
use App\Models\TransactionProduct;
use App\Models\Service;
use App\Models\Product;
use App\Models\User;
use App\Models\Commission;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    // Menampilkan daftar transaksi
    public function index(Request $request)
    {
        $query = Transaction::with(['capster', 'createdBy']);

        if (Auth::user()->role === 'capster') {
            $query->where('capster_id', Auth::id());
        }

        // Filter rentang tanggal (berdasarkan transaction_date)
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        // Filter status
        if ($request->filled('status') && in_array($request->status, [
            'menunggu',
            'diproses',
            'selesai',
            'dibatalkan',
        ], true)) {
            $query->where('status', $request->status);
        }

        // Sorting: Tanggal Terbaru (default), Terlama, Total Bayar Terbesar, Terkecil, Invoice
        switch ($request->input('sort')) {
            case 'oldest':
                $query->orderBy('transaction_date', 'asc')->orderBy('id', 'asc');
                break;

            case 'total_desc':
                $query->orderByDesc('total')->orderByDesc('transaction_date')->orderByDesc('id');
                break;

            case 'total_asc':
                $query->orderBy('total')->orderByDesc('transaction_date')->orderByDesc('id');
                break;

            case 'invoice_asc':
                $query->orderBy('invoice_number', 'asc');
                break;

            case 'invoice_desc':
                $query->orderBy('invoice_number', 'desc');
                break;

            case 'latest':
            default:
                $query->orderBy('transaction_date', 'desc')->orderByDesc('id');
                break;
        }

        $transactions = $query->get();

        return view('transactions.index', compact('transactions'));
    }

    // Menampilkan form transaksi
    public function create()
    {
        $services = Service::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();

        $capsters = User::whereIn('role', ['owner', 'capster'])
            ->where('is_active', true)
            ->get();

        return view('transactions.create', compact(
            'services',
            'products',
            'capsters'
        ));
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $rules = [
            'services' => ['nullable', 'array'],
            'services.*.service_id' => [
                'required',
                Rule::exists('services', 'id')->where('is_active', true),
            ],
            'services.*.quantity' => ['required', 'integer', 'min:1'],

            'products' => ['nullable', 'array'],
            'products.*.product_id' => [
                'required',
                Rule::exists('products', 'id')->where('is_active', true),
            ],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ];

        if (Auth::user()->role === 'owner') {
            $rules['capster_id'] = [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereIn('role', ['owner', 'capster'])
                        ->where('is_active', true);
                }),
            ];
        }

        $validated = $request->validate($rules, [
            'services.*.service_id.required' => 'Layanan harus dipilih.',
            'services.*.service_id.exists' => 'Layanan yang dipilih tidak tersedia.',
            'services.*.quantity.required' => 'Jumlah layanan harus diisi.',
            'services.*.quantity.integer' => 'Jumlah layanan harus berupa angka.',
            'services.*.quantity.min' => 'Jumlah layanan minimal 1.',

            'products.*.product_id.required' => 'Produk harus dipilih.',
            'products.*.product_id.exists' => 'Produk yang dipilih tidak tersedia.',
            'products.*.quantity.required' => 'Jumlah produk harus diisi.',
            'products.*.quantity.integer' => 'Jumlah produk harus berupa angka.',
            'products.*.quantity.min' => 'Jumlah produk minimal 1.',
        ]);

        $capsterId = Auth::user()->role === 'capster'
            ? Auth::id()
            : $validated['capster_id'];

        $services = $validated['services'] ?? [];
        $products = $validated['products'] ?? [];

        if (count($services) === 0 && count($products) === 0) {
            throw ValidationException::withMessages([
                'services' => 'Pilih minimal satu layanan atau produk.',
            ]);
        }

        return DB::transaction(function () use ($capsterId, $services, $products) {
            $total = 0;

            // Hitung total jumlah setiap produk yang dipilih
            $requestedQuantities = [];

            foreach ($products as $item) {
                $productId = $item['product_id'];

                if (!isset($requestedQuantities[$productId])) {
                    $requestedQuantities[$productId] = 0;
                }

                $requestedQuantities[$productId] += $item['quantity'];
            }

            // Periksa stok sebelum transaksi dibuat
            $availableProducts = [];

            foreach ($requestedQuantities as $productId => $requestedQuantity) {
                $product = Product::where('is_active', true)
                    ->whereKey($productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->stock < $requestedQuantity) {
                    throw ValidationException::withMessages([
                        'products' => "Stok {$product->product_name} tidak mencukupi. Stok tersedia: {$product->stock}, jumlah diminta: {$requestedQuantity}.",
                    ]);
                }

                $availableProducts[$productId] = $product;
            }

            // Buat transaksi setelah stok dinyatakan mencukupi
            $transaction = Transaction::create([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'created_by' => Auth::id(),
                'capster_id' => $capsterId,
                'transaction_date' => now(),
                'status' => 'menunggu',
                'payment_method' => null,
                'total' => 0,
            ]);

            // Simpan layanan
            foreach ($services as $item) {
                $service = Service::where('is_active', true)
                    ->findOrFail($item['service_id']);

                $subtotal = $service->price * $item['quantity'];

                TransactionService::create([
                    'transaction_id' => $transaction->id,
                    'service_id' => $service->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $service->price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            // Simpan produk
            foreach ($products as $item) {
                $product = $availableProducts[$item['product_id']];

                $subtotal = $product->price * $item['quantity'];

                TransactionProduct::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $transaction->update(['total' => $total]);

            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil dibuat.');
        });
    }

    // Menampilkan detail transaksi
    public function show(Transaction $transaction)
    {
        if (
            Auth::user()->role === 'capster' &&
            $transaction->capster_id !== Auth::id()
        ) {
            abort(403, 'Kamu tidak memiliki akses ke transaksi ini.');
        }

        $transaction->load([
            'capster',
            'createdBy',
            'transactionServices.service',
            'transactionServices.commission',
            'transactionProducts.product',
        ]);

        return view('transactions.show', compact('transaction'));
    }

    // Memperbarui status transaksi
    public function updateStatus(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['diproses', 'selesai', 'dibatalkan']),
            ],
            'payment_method' => [
                'nullable',
                Rule::in(['cash', 'qris']),
                'required_if:status,selesai',
            ],
        ]);

        return DB::transaction(function () use ($validated, $transaction) {
            $transaction = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                Auth::user()->role === 'capster' &&
                $transaction->capster_id !== Auth::id()
            ) {
                abort(403, 'Kamu tidak memiliki akses ke transaksi ini.');
            }

            if (in_array($transaction->status, ['selesai', 'dibatalkan'])) {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi yang sudah selesai atau dibatalkan tidak dapat diubah lagi.',
                ]);
            }

            $allowedTransitions = [
                'menunggu' => ['diproses', 'dibatalkan'],
                'diproses' => ['selesai', 'dibatalkan'],
            ];

            if (!in_array(
                $validated['status'],
                $allowedTransitions[$transaction->status] ?? [],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status transaksi tidak sesuai alur.',
                ]);
            }

            if ($validated['status'] === 'dibatalkan') {
                $transaction->update(['status' => 'dibatalkan']);

                return redirect()->route('transactions.show', $transaction)
                    ->with('success', 'Transaksi berhasil dibatalkan.');
            }

            if ($validated['status'] === 'diproses') {
                $transaction->update(['status' => 'diproses']);

                return redirect()->route('transactions.show', $transaction)
                    ->with('success', 'Status transaksi diperbarui menjadi diproses.');
            }

            // Proses stok dan komisi ketika transaksi selesai
            $transaction->load([
                'transactionServices.service',
                'transactionProducts.product',
            ]);

            // Periksa dan kurangi stok produk
            foreach ($transaction->transactionProducts as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$product->product_name} tidak mencukupi.",
                    ]);
                }

                $product->decrement('stock', $item->quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'transaction_product_id' => $item->id,
                    'created_by' => Auth::id(),
                    'movement_type' => 'out',
                    'quantity' => $item->quantity,
                    'movement_date' => now(),
                    'notes' => 'Penjualan melalui transaksi ' . $transaction->invoice_number,
                ]);
            }

            // Catat komisi berdasarkan pengaturan komisi saat ini
            foreach ($transaction->transactionServices as $item) {
                $commissionSetting = $item->service->serviceCommission;

                $commissionAmount = $commissionSetting
                    ? $commissionSetting->commission_amount * $item->quantity
                    : 0;

                Commission::firstOrCreate(
                    ['transaction_service_id' => $item->id],
                    [
                        'capster_id' => $transaction->capster_id,
                        'amount' => $commissionAmount,
                    ]
                );
            }

            $transaction->update([
                'status' => 'selesai',
                'payment_method' => $validated['payment_method'],
            ]);

            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaksi selesai. Stok dan komisi berhasil diproses.');
        });
    }
}