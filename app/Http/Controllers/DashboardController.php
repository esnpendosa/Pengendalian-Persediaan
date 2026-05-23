<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Sale;
use App\Models\Product;
use App\Models\AnalysisResult;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSalesValue = 0;
        $allSales = Sale::with('product')->get();
        foreach($allSales as $s) {
            $totalSalesValue += ($s->jumlah * ($s->product->harga_jual ?? 0));
        }
        
        $products = Product::with('analysisResult')->get();
        
        $countA = AnalysisResult::where('kategori_abc', 'A')->count();
        $countB = AnalysisResult::where('kategori_abc', 'B')->count();
        $countC = AnalysisResult::where('kategori_abc', 'C')->count();
        
        $reorderAlerts = [];
        foreach($products as $p) {
            $rop = $p->analysisResult->rop ?? 0;
            if ($p->stok <= $rop) {
                $reorderAlerts[] = $p;
            }
        }

        return view('dashboard', compact('totalSalesValue', 'countA', 'countB', 'countC', 'reorderAlerts', 'products'));
    }
}
