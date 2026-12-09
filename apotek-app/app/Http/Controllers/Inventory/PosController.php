<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class PosController extends Controller
{
    // Menampilkan Halaman Kasir / POS
   public function index()
    {
        $medicines = Medicine::all();
    
    return view('inventory.pos.index', compact('medicines'));
    }

    // Memproses Transaksi Penjualan
    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:medicines,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($request->cart as $item) {
                $medicine = Medicine::findOrFail($item['id']);
                $totalAmount += $medicine->selling_price * $item['quantity'];
            }

            $paidAmount = $request->paid_amount;
            if ($paidAmount < $totalAmount) {
                return response()->json(['message' => 'Uang pembayaran kurang dari total belanja!'], 400);
            }

            $changeAmount = $paidAmount - $totalAmount;
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            // Simpan ke tabel sales
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'user_id' => auth()->id(),
            ]);

            // Simpan detail dan kurangi stok obat
            foreach ($request->cart as $item) {
                $medicine = Medicine::findOrFail($item['id']);
                $quantity = $item['quantity'];

                if ($medicine->stock < $quantity) {
                    throw new \Exception("Stok obat {$medicine->name} tidak mencukupi!");
                }

                // Kurangi stok
                $medicine->stock -= $quantity;
                $medicine->save();

                // Simpan detail penjualan
                $sale->details()->create([
                    'medicine_id' => $medicine->id,
                    'quantity' => $quantity,
                    'price' => $medicine->selling_price,
                    'subtotal' => $medicine->selling_price * $quantity,
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'invoice' => $invoiceNumber
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}