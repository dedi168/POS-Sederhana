<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
{
    // Ambil pilihan jumlah per halaman dari request, default 10
    $perPage = $request->input('per_page', 10);

    // Ambil data dengan pagination
    $medicines = Medicine::latest()->paginate($perPage)->appends(['per_page' => $perPage]);

    return view('inventory.medicines.index', compact('medicines'));
}

    public function create()
    {
        return view('inventory.medicines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'expired_date' => 'nullable|date',
        ]);

        Medicine::create($request->all());

        return redirect()->route('inventory.medicines.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Medicine $medicine)
    {
        return view('inventory.medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'expired_date' => 'nullable|date',
        ]);

        $medicine->update($request->all());

        return redirect()->route('inventory.medicines.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('inventory.medicines.index')->with('success', 'Data obat berhasil dihapus.');
    }
    // Menampilkan form tambah stok / restock
    public function restockCreate(Medicine $medicine)
    {
        return view('inventory.medicines.restock', compact('medicine'));
    }

    // Memproses penambahan stok dan memperbarui stok utama
    public function restockStore(Request $request, Medicine $medicine)
    {
        $request->validate([
            'stock_added' => 'required|integer|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'expired_date' => 'required|date',
        ]);

        // 1. Simpan riwayat stok masuk
        $medicine->histories()->create([
            'stock_added' => $request->stock_added,
            'purchase_price' => $request->purchase_price,
            'expired_date' => $request->expired_date,
        ]);

        // 2. Tambahkan otomatis ke stok utama obat
        $medicine->stock += $request->stock_added;
        
        // Opsional: Perbarui harga beli & expired date ke batch terbaru jika diinginkan
        $medicine->purchase_price = $request->purchase_price;
        $medicine->expired_date = $request->expired_date;
        
        $medicine->save();

        return redirect()->route('inventory.medicines.index')->with('success', 'Stok obat berhasil ditambahkan secara otomatis.');
    }
}