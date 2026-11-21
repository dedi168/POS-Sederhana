<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user', 'items.product'])->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal_pembelian' => 'required|date',
            'product_id' => 'required|array',
            'jumlah' => 'required|array',
            'harga_beli' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $totalBiaya = 0;
            $itemsData = [];

            foreach ($request->product_id as $index => $productId) {
                $jumlah = $request->jumlah[$index];
                $hargaBeli = $request->harga_beli[$index];
                $subtotal = $jumlah * $hargaBeli;
                $totalBiaya += $subtotal;

                $itemsData[] = [
                    'product_id' => $productId,
                    'jumlah' => $jumlah,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $subtotal,
                ];
            }

            // Simpan master pembelian
            $purchase = Purchase::create([
                'user_id' => auth()->id(),
                'supplier_id' => $request->supplier_id,
                'tanggal_pembelian' => $request->tanggal_pembelian,
                'total_biaya' => $totalBiaya,
            ]);

            // Simpan detail dan update stok & harga beli produk secara otomatis
            foreach ($itemsData as $item) {
                $purchase->items()->create($item);

                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->stok += $item['jumlah'];
                    $product->harga_beli = $item['harga_beli']; // Update modal terbaru jika berubah
                    $product->save();
                }
            }

            DB::commit();
            return redirect()->route('purchases.index')->with('success', 'Transaksi pembelian berhasil disimpan & stok bertambah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}