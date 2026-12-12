<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\transaction;
use App\Models\transaction_detail;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();
        return view('transactions.index', compact('products'));
    }

    public function create()
    {
        $products = Product::where('stok', '>', 0)->get();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        // Logika validasi, simpan transaksi & detail, lalu kurangi stok produk
    }
}