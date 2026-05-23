@extends('layouts.app')

@section('content')
<div class="grid">
    <!-- Total Penjualan -->
    <div class="card" style="border-left: 4px solid var(--primary);">
        <div style="color: var(--text-muted); font-size: 14px; margin-bottom: 8px;">Total Penjualan</div>
        <div style="font-size: 24px; font-weight: 700;">Rp {{ number_format($totalSalesValue, 0, ',', '.') }}</div>
    </div>

    <!-- Jumlah Produk Categories -->
    <div class="card" style="border-left: 4px solid var(--secondary);">
        <div style="color: var(--text-muted); font-size: 14px; margin-bottom: 8px;">Jumlah Produk Produk (A/B/C)</div>
        <div style="display: flex; gap: 16px; font-size: 20px; font-weight: 700;">
            <div style="color: #1E40AF;">{{ $countA }} <span style="font-size: 10px; color: var(--text-muted);">Kat A</span></div>
            <div style="color: #92400E;">{{ $countB }} <span style="font-size: 10px; color: var(--text-muted);">Kat B</span></div>
            <div style="color: #374151;">{{ $countC }} <span style="font-size: 10px; color: var(--text-muted);">Kat C</span></div>
        </div>
    </div>

    <!-- Reorder Alert -->
    <div class="card" style="border-left: 4px solid var(--danger);">
        <div style="color: var(--text-muted); font-size: 14px; margin-bottom: 8px;">Reorder Alert</div>
        <div style="font-size: 24px; font-weight: 700; color: var(--danger);">{{ count($reorderAlerts) }} <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">butuh stok</span></div>
    </div>
</div>

@if(count($reorderAlerts) > 0)
    <div class="alert alert-warning">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86a2 2 0 0 1 3.42 0l8 14A2 2 0 0 1 19.86 21H4.14a2 2 0 0 1-1.72-3l8-14z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        <div>
            <strong>Perhatian:</strong> Terdapat {{ count($reorderAlerts) }} produk yang sudah mencapai batas Reorder Point (ROP). Segera lakukan pemesanan ulang.
        </div>
    </div>
@endif

<div class="grid" style="grid-template-columns: 2fr 1fr;">
    <div class="card">
        <h3>Status Stok</h3>
        <canvas id="stockChart" style="margin-top: 24px;"></canvas>
    </div>
    <div class="card">
        <h3>Kategori Produk</h3>
        <canvas id="categoryChart" style="margin-top: 24px;"></canvas>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom: 16px;">Ringkasan Produk</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Stok Saat Ini</th>
                <th>Kategori ABC</th>
                <th>ROP</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p->nama_produk }}</td>
                    <td>{{ $p->stok }}</td>
                    <td><span class="badge badge-{{ strtolower($p->analysisResult->kategori_abc ?? 'none') }}">{{ $p->analysisResult->kategori_abc ?? '-' }}</span></td>
                    <td>{{ $p->analysisResult->rop ?? '-' }}</td>
                    <td>
                        @if($p->stok <= ($p->analysisResult->rop ?? 0))
                            <span style="color: var(--danger); font-weight: 600;">Reorder!</span>
                        @else
                            <span style="color: var(--secondary); font-weight: 600;">Aman</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const stockCtx = document.getElementById('stockChart').getContext('2d');
    new Chart(stockCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($products->pluck('nama_produk')) !!},
            datasets: [{
                label: 'Stok Saat Ini',
                data: {!! json_encode($products->pluck('stok')) !!},
                backgroundColor: 'rgba(79, 70, 229, 0.2)',
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 2,
                borderRadius: 8
            }, {
                label: 'ROP',
                data: {!! json_encode($products->map(fn($p) => $p->analysisResult->rop ?? 0)) !!},
                type: 'line',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderDash: [5, 5],
                fill: false
            }]
        }
    });

    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: ['Kat A', 'Kat B', 'Kat C'],
            datasets: [{
                data: [{{ $countA }}, {{ $countB }}, {{ $countC }}],
                backgroundColor: ['#DBEAFE', '#FEF3C7', '#F3F4F6'],
                hoverOffset: 4
            }]
        }
    });
</script>
@endsection
