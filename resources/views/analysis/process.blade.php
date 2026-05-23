@extends('layouts.app')

@section('title', 'Proses Analisis')

@section('content')
<div class="card" style="text-align: center; padding: 60px 40px;">
    <div style="width: 80px; height: 80px; background-color: #EEF2FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; color: var(--primary);">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
    </div>
    <h2 style="margin-bottom: 8px;">Jalankan Analisis Persediaan</h2>
    <p style="color: var(--text-muted); margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto;">
        Sistem akan menghitung Kategori ABC berdasarkan nilai penjualan, serta menghitung nilai Economic Order Quantity (EOQ) dan Reorder Point (ROP) untuk setiap produk.
    </p>
    
    <form action="{{ route('analysis.run') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary" style="padding: 16px 40px; font-size: 16px;">
            Mulai Proses Analisis
        </button>
    </form>
</div>

<div class="card">
    <h3>Status Analisis Penjualan</h3>
    <div style="margin-top: 24px;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
            <span style="color: var(--text-muted);">Menghitung total kontribusi...</span>
            <span style="font-weight: 600;">Siap</span>
        </div>
        <div style="width: 100%; height: 8px; background-color: #F3F4F6; border-radius: 4px;">
            <div style="width: 100%; height: 100%; background-color: var(--secondary); border-radius: 4px;"></div>
        </div>
    </div>
</div>
@endsection
