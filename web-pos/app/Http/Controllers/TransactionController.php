<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();
        $heldSales = Sale::with('items.product')->where('status', 'hold')->latest()->get();

        $resumedItems = session('resumed_items', []);
        session()->forget('resumed_items');

        return view('transactions.index', compact('products', 'heldSales', 'resumedItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|array|min:1',
            'jumlah' => 'required|array|min:1',
            'metode_pembayaran' => 'required|string',
            'bayar' => 'nullable|numeric|min:0', // Ubah ke nullable agar saat Hold tidak gagal validasi
        ], [
            'product_id.required' => 'Keranjang belanja masih kosong! Pilih produk terlebih dahulu.',
        ]);

        $action = $request->input('action', 'checkout');
        $status = ($action === 'hold') ? 'hold' : 'completed';
        $inputBayar = $request->bayar ?? 0;

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            $itemsData = [];

            foreach ($request->product_id as $index => $productId) {
                $product = Product::findOrFail($productId);
                $jumlah = $request->jumlah[$index];

                if ($status === 'completed' && $product->stok < $jumlah) {
                    return back()->with('error', "Stok untuk produk {$product->nama_barang} tidak mencukupi!");
                }

                $subtotal = $jumlah * $product->harga_jual;
                $totalHarga += $subtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $product->harga_jual,
                    'subtotal' => $subtotal,
                ];
            }

            if ($status === 'completed' && $request->metode_pembayaran === 'Tunai' && $inputBayar < $totalHarga) {
                return back()->with('error', 'Uang pembayaran tunai kurang dari total belanja!');
            }

            if ($status === 'hold') {
                $bayar = 0;
                $kembalian = 0;
            } else {
                $bayar = $request->metode_pembayaran === 'Tunai' ? $inputBayar : $totalHarga;
                $kembalian = $request->metode_pembayaran === 'Tunai' ? $bayar - $totalHarga : 0;
            }

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'status' => $status,
            ]);

            foreach ($itemsData as $item) {
                $sale->items()->create($item);

                if ($status === 'completed') {
                    $product = Product::find($item['product_id']);
                    $product->stok -= $item['jumlah'];
                    $product->save();
                }
            }

            DB::commit();

            if ($status === 'hold') {
                return redirect()->route('transactions.index')
                                 ->with('success', 'Transaksi berhasil ditahan (Hold).');
            }

            return redirect()->route('transactions.index', ['last_sale' => $sale->id])
                             ->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function resumeHold($id)
    {
        $sale = Sale::with('items.product')->findOrFail($id);

        if ($sale->status !== 'hold') {
            return back()->with('error', 'Transaksi tidak valid.');
        }

        session(['resumed_items' => $sale->items]);
        $sale->delete();

        return redirect()->route('transactions.index');
    }

    public function receipt(Sale $sale)
    {
        $sale->load('items.product', 'user');
        return view('transactions.receipt', compact('sale'));
    }
}