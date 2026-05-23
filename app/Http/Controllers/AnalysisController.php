<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnalysisResult;
use App\Services\InventoryService;

class AnalysisController extends Controller
{
    public function process()
    {
        return view('analysis.process');
    }

    public function run(InventoryService $service)
    {
        $service->performAnalysis();
        return redirect()->route('analysis.report')->with('success', 'Analisis ABC, EOQ, dan ROP berhasil dilakukan!');
    }

    public function report()
    {
        // Eager-load products with their total sales sum
        $results = AnalysisResult::with(['product' => function($q) {
            $q->withSum('sales as total_sales', 'jumlah');
        }])->get();

        // Sort by investment value (D * P) in descending order to match Excel's exact layout
        $results = $results->sortByDesc(function($r) {
            $demand = $r->product->total_sales ?? 0;
            return $demand * $r->product->harga_jual;
        })->values();

        return view('analysis.report', compact('results'));
    }
}
