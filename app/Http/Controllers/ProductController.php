<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Ambil semua data produk dari database
        $products = Product::all();

        // 2. Kirim variabel $products ke view (nama variabel di compact harus sama)
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // menyimpan data
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'deskripsi'   => 'required',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'deskripsi'   => 'required',
        ]);

        // cari produk berdasarkan ID
        $product = Product::findOrFail($id);

        // update
        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // hapus data berdasarkan id
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus');
    }

    /**
     * Download data produk sebagai PDF.
     * Nama method harus sama dengan yang dipanggil di routes/web.php (exportPdf).
     */
        public function exportPdf()
    {
        // Ambil semua data products
        $products = Product::all();

        // Muat view khusus PDF
       $pdf = Pdf::loadView('products.product_pdf', compact('products'))
          ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Data-Product-RunSpike.pdf');
    }
}
