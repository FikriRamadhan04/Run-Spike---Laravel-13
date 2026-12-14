<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Support\CartParser;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)
            ->orderBy('nama_barang')
            ->get(['id', 'nama_barang', 'harga', 'stok']);

        return view('transactions.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
        ], [
            'items.required'              => 'Keranjang masih kosong. Tambahkan minimal satu barang.',
            'items.min'                   => 'Keranjang masih kosong. Tambahkan minimal satu barang.',
            'items.*.product_id.required' => 'Ada baris barang yang belum dipilih.',
            'items.*.product_id.exists'   => 'Ada barang yang tidak ditemukan.',
            'items.*.qty.required'        => 'Jumlah (qty) wajib diisi.',
            'items.*.qty.integer'         => 'Jumlah (qty) harus berupa angka.',
            'items.*.qty.min'             => 'Jumlah (qty) minimal 1.',
        ]);

        // Gabungkan baris dengan barang yang sama (qty dijumlahkan)
        $cart = [];
        foreach ($request->input('items') as $item) {
            $id = (int) $item['product_id'];
            $cart[$id] = ($cart[$id] ?? 0) + (int) $item['qty'];
        }

        $transaction = DB::transaction(function () use ($cart) {
            // Kunci semua produk di keranjang (urut id supaya tidak deadlock)
            $products = Product::whereIn('id', array_keys($cart))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Cek stok semua barang dulu sebelum menyimpan apa pun
            $errors = [];
            foreach ($cart as $id => $qty) {
                $product = $products[$id];
                if ($product->stok < $qty) {
                    $errors[] = "Stok {$product->nama_barang} tidak cukup (diminta {$qty}, tersisa {$product->stok}).";
                }
            }
            if ($errors) {
                throw ValidationException::withMessages(['items' => $errors]);
            }

            $total = 0;
            foreach ($cart as $id => $qty) {
                $total += $products[$id]->harga * $qty;
            }

            $transaction = Transaction::create([
                'no_nota'     => 'TRX-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'total_harga' => $total,
            ]);

            foreach ($cart as $id => $qty) {
                $product = $products[$id];

                $transaction->details()->create([
                    'product_id'   => $product->id,
                    'qty'          => $qty,
                    'harga_satuan' => $product->harga,
                    'subtotal'     => $product->harga * $qty,
                ]);

                $product->decrement('stok', $qty);
            }

            return $transaction;
        });

        return redirect()->route('transactions.index')
            ->with('success', "Transaksi {$transaction->no_nota} berhasil disimpan.");
    }

    /**
     * Asisten Kasir AI: ubah kalimat pesanan menjadi isi keranjang.
     */
    public function aiParse(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:500',
        ], [
            'text.required' => 'Tulis pesanan dulu, contoh: jual 2 Adidas dan 1 Puma.',
            'text.max'      => 'Pesanan terlalu panjang (maksimal 500 karakter).',
        ]);

        $products = Product::where('stok', '>', 0)
            ->get(['id', 'nama_barang', 'harga', 'stok'])
            ->toArray();

        return response()->json(CartParser::parse($request->input('text'), $products));
    }

    public function history()
    {
        $transactions = Transaction::with('details.product')
            ->latest()
            ->get();

        return view('transactions.history', compact('transactions'));
    }

    public function historyPdf()
    {
        $transactions = Transaction::with('details.product')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('transactions.history_pdf', compact('transactions'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Riwayat-Transaksi-RunSpike.pdf');
    }
}