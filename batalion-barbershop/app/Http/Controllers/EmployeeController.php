<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function create()
    {
        return view('employees.create');
    }

    // Menampilkan daftar karyawan (search + filter role + sorting nama & tanggal bergabung)
    public function index(Request $request)
    {
        $query = User::where('role', 'capster');

        if ($request->filled('role')) {
            $role = $request->string('role')->toString();
            if (in_array($role, ['owner', 'capster'], true)) {
                $query = User::where('role', $role);
            }
        }

        if ($request->filled('q')) {
            $search = trim($request->string('q')->toString());
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            }
        }

        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'name_asc' => $query = $query->orderBy('name', 'asc'),
            'oldest'   => $query = $query->orderBy('created_at', 'asc'),
            default    => $query = $query->latest(),
        };

        $employees = $query->get();

        return view('employees.index', compact('employees'));
    }

    // Membuat akun capster
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        $temporaryPassword = Str::random(10);

        $employee = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $temporaryPassword,
            'role' => 'capster',
            'is_active' => true,
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Akun berhasil dibuat.')
            ->with('temporary_password', $temporaryPassword)
            ->with('employee_name', $employee->name);
    }

    // Menampilkan detail karyawan
    public function show(User $employee)
    {
        abort_unless(in_array($employee->role, ['owner', 'capster'], true), 404);

        return view('employees.show', compact('employee'));
    }

    // Menampilkan form edit
    public function edit(User $employee)
    {
        abort_unless(in_array($employee->role, ['owner', 'capster'], true), 404);

        return view('employees.edit', compact('employee'));
    }

    // Memperbarui data karyawan
    public function update(Request $request, User $employee)
    {
        abort_unless(in_array($employee->role, ['owner', 'capster'], true), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->id),
            ],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'is_active.required' => 'Status akun wajib dipilih.',
            'is_active.boolean' => 'Format status akun tidak valid.',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // Menghapus akun secara soft delete
    public function destroy(User $employee)
    {
        abort_unless(in_array($employee->role, ['owner', 'capster'], true), 404);

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Akun karyawan berhasil dihapus.');
    }
}