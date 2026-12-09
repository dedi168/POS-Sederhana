<?php

namespace App\Http\Controllers\Hris;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Menampilkan daftar pegawai dengan fitur pencarian dan pagination.
     */
    public function index(Request $request)
    {
        $query = Employee::query();

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('full_name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('nip', 'like', '%' . $searchTerm . '%');
            });
        }

        $employees = $query->latest()->paginate(10)->withQueryString();

        return view('hris.employees.index', compact('employees'));
    }

    /**
     * Menampilkan form tambah pegawai.
     */
    public function create()
    {
        return view('hris.employees.create');
    }

    /**
     * Menyimpan data pegawai baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|unique:employees,nip',
            'full_name' => 'required|string|max:255',
            'role' => 'required|string',
            'email' => 'nullable|email|max:255',
            'base_salary' => 'required|numeric',
        ]);

        Employee::create([
            'nip' => $request->nip,
            'full_name' => $request->full_name,
            'role' => $request->role,
            'email' => $request->email,
            'license_number' => $request->license_number,
            'license_expiry' => $request->license_expiry,
            'base_salary' => $request->base_salary,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('hris.employees.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pegawai tertentu.
     */
    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('hris.employees.show', compact('employee'));
    }

    /**
     * Menampilkan form edit pegawai.
     */
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('hris.employees.edit', compact('employee'));
    }

    /**
     * Memperbarui data pegawai di database.
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'nip' => 'required|string|unique:employees,nip,' . $id,
            'full_name' => 'required|string|max:255',
            'role' => 'required|string',
            'email' => 'nullable|email|max:255',
            'base_salary' => 'required|numeric',
        ]);

        $employee->update([
            'nip' => $request->nip,
            'full_name' => $request->full_name,
            'role' => $request->role,
            'email' => $request->email,
            'license_number' => $request->license_number,
            'license_expiry' => $request->license_expiry,
            'base_salary' => $request->base_salary,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('hris.employees.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Menghapus data pegawai.
     */
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('hris.employees.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}