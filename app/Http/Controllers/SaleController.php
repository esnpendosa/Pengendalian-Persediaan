<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('product')->orderBy('tanggal', 'desc')->get();
        $products = Product::all();
        return view('sales.index', compact('sales', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:tb_produk,id_produk',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $product = Product::find($request->id_produk);
        
        if ($product->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi untuk transaksi ini!');
        }

        Sale::create([
            'id_produk' => $request->id_produk,
            'id_pengguna' => Auth::id(),
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
        ]);

        // Subtract from product stock
        $product->stok -= $request->jumlah;
        $product->save();

        return redirect()->back()->with('success', 'Data penjualan berhasil ditambahkan!');
    }
}
