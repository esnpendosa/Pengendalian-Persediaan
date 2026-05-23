@extends('layouts.app')

@section('title', 'Laporan Hasil Analisis')

@section('content')
<!-- KPI Cards Grid -->
<div class="grid" style="margin-bottom: 32px;">
    <!-- Card 1: Total Produk -->
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(79, 70, 229, 0.1); color: var(--primary);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Total Produk</span>
            <span class="kpi-value">{{ $results->count() }}</span>
        </div>
    </div>
    
    <!-- Card 2: Kategori A -->
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(59, 130, 246, 0.1); color: #2563EB;">
            <span style="font-size: 20px; font-weight: 800;">A</span>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Kategori A (Prioritas Tinggi)</span>
            <span class="kpi-value">{{ $results->where('kategori_abc', 'A')->count() }} Item</span>
        </div>
    </div>

    <!-- Card 3: Kategori B -->
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning);">
            <span style="font-size: 20px; font-weight: 800;">B</span>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Kategori B (Prioritas Sedang)</span>
            <span class="kpi-value">{{ $results->where('kategori_abc', 'B')->count() }} Item</span>
        </div>
    </div>

    <!-- Card 4: Kategori C -->
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(107, 114, 128, 0.1); color: var(--text-muted);">
            <span style="font-size: 20px; font-weight: 800;">C</span>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Kategori C (Prioritas Rendah)</span>
            <span class="kpi-value">{{ $results->where('kategori_abc', 'C')->count() }} Item</span>
        </div>
    </div>
</div>

<!-- Main Card & Tabs -->
<div class="card" style="padding: 32px; border: 1px solid rgba(229, 231, 235, 0.5);">
    <div class="report-header">
        <div>
            <h3 style="font-size: 20px; font-weight: 700; color: var(--text-main); margin-bottom: 4px;">Tabel Hasil Analisis Persediaan</h3>
            <p style="color: var(--text-muted); font-size: 14px;">Bandingkan data awal model EOQ dengan hasil klasifikasi analisis ABC dan ROP.</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="{{ route('analysis.process') }}" class="btn btn-secondary" style="padding: 10px 20px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                Jalankan Ulang Analisis
            </a>
        </div>
    </div>

    <!-- Search and Tabs Bar -->
    <div class="controls-row">
        <!-- Search Input -->
        <div class="search-wrapper">
            <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="productSearch" placeholder="Cari nama produk..." onkeyup="filterTables()">
        </div>

        <!-- Custom Tabs Navigation -->
        <div class="tabs-nav">
            <button class="tab-btn active" onclick="switchTab(event, 'tab1')">
                <span>Data Awal</span>
            </button>
            <button class="tab-btn" onclick="switchTab(event, 'tab2')">
                <span>Analisis ABC, EOQ, ROP</span>
            </button>
        </div>
    </div>

    <!-- TAB 1: Data Excel 1 Table -->
    <div id="tab1" class="tab-content active-content">
        <div class="table-container">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Produk</th>
                        <th style="text-align: right;">Volume Penjualan<br><span style="font-size: 10px; font-weight: normal; text-transform: lowercase;">(unit/bulan)</span></th>
                        <th style="text-align: right;">Harga Jual</th>
                     <!--   <th style="text-align: right;">Permintaan Tahunan<br><span style="font-size: 10px; font-weight: normal; text-transform: lowercase;">(unit/tahun)</span></th>
                        <th style="text-align: right;">Biaya Pemesanan</th>
                        <th style="text-align: right;">Biaya Penyimpanan</th>
                        <th style="text-align: right; color: var(--primary); font-weight: 700;">EOQ<br><span style="font-size: 10px; font-weight: normal; text-transform: lowercase;">(unit/order)</span></th> -->
                    </tr>
                </thead>
                <tbody id="tableBody1">
                    @forelse($results as $index => $r)
                        <tr class="product-row">
                            <td class="row-no" style="font-weight: 600; color: var(--text-muted);">{{ $index + 1 }}</td>
                            <td class="product-name" style="font-weight: 600; color: var(--text-main);">{{ $r->product->nama_produk }}</td>
                            <td style="text-align: right; font-weight: 500;">{{ number_format(($r->product->total_sales ?? 0) / 12, 0, ',', '.') }}</td>
                            <td style="text-align: right; font-weight: 500;">Rp {{ number_format($r->product->harga_jual, 0, ',', '.') }}</td>
                        <!--     <td style="text-align: right; font-weight: 500;">{{ number_format($r->product->total_sales ?? 0, 0, ',', '.') }}</td>
                            <td style="text-align: right; color: var(--text-muted);">Rp 75.000,00</td>
                            <td style="text-align: right; font-weight: 500;">Rp {{ number_format($r->product->harga_jual * 0.25, 0, ',', '.') }}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">{{ number_format($r->eoq, 0, ',', '.') }}</td> -->
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 48px;">
                                Belum ada hasil analisis. Klik tombol di atas untuk menjalankan analisis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: Data Excel 2 Table -->
    <div id="tab2" class="tab-content">
        <div class="table-container">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Produk</th>
                        <th style="width: 120px; text-align: center;">Kategori</th>
                        <th style="text-align: right;">D<br><span style="font-size: 10px; font-weight: normal; text-transform: lowercase;">(unit/tahun)</span></th>
                        <th style="text-align: right;">EOQ<br><span style="font-size: 10px; font-weight: normal; text-transform: lowercase;">(unit)</span></th>
                        <th style="text-align: right; color: #E11D48; font-weight: 700;">ROP<br><span style="font-size: 10px; font-weight: normal; text-transform: lowercase;">(unit)</span></th>
                        <th>Kebijakan / Rekomendasi</th>
                    </tr>
                </thead>
                <tbody id="tableBody2">
                    @forelse($results as $index => $r)
                        <tr class="product-row">
                            <td class="row-no" style="font-weight: 600; color: var(--text-muted);">{{ $index + 1 }}</td>
                            <td class="product-name" style="font-weight: 600; color: var(--text-main);">{{ $r->product->nama_produk }}</td>
                            <td style="text-align: center;">
                                <span class="badge-premium badge-{{ strtolower($r->kategori_abc) }}">{{ $r->kategori_abc }}</span>
                            </td>
                            <td style="text-align: right; font-weight: 500;">{{ number_format($r->product->total_sales ?? 0, 0, ',', '.') }}</td>
                            <td style="text-align: right; font-weight: 500;">{{ number_format($r->eoq, 0, ',', '.') }}</td>
                            <td style="text-align: right; font-weight: 700; color: #E11D48;">{{ number_format($r->rop, 0, ',', '.') }}</td>
                            <td>
                                @if($r->kategori_abc == 'A')
                                    <div class="policy-wrapper policy-a">
                                        <strong>Reorder cepat, safety tinggi.</strong> Kontribusi penjualan sangat tinggi, pastikan stok tidak pernah kosong.
                                    </div>
                                @elseif($r->kategori_abc == 'B')
                                    <div class="policy-wrapper policy-b">
                                        <strong>Reorder berkala, safety sedang.</strong> Kontribusi penjualan menengah, pemantauan berkala diperlukan.
                                    </div>
                                @else
                                    <div class="policy-wrapper policy-c">
                                        <strong>Reorder stok habis, safety rendah.</strong> Kontribusi penjualan rendah, pemesanan dapat dilakukan lebih santai.
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 48px;">
                                Belum ada hasil analisis. Klik tombol di atas untuk menjalankan analisis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Premium KPI Cards Styling */
    .kpi-card {
        background-color: var(--card-bg);
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05), 0 2px 8px -1px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(229, 231, 235, 0.5);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.1), 0 8px 16px -6px rgba(79, 70, 229, 0.05);
        border-color: rgba(79, 70, 229, 0.2);
    }

    .kpi-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .kpi-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .kpi-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
    }

    .kpi-value {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-main);
    }

    /* Layout Headers and Controls */
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .controls-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap-reverse;
        gap: 20px;
    }

    /* Search input premium styling */
    .search-wrapper {
        position: relative;
        width: 320px;
        max-width: 100%;
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        pointer-events: none;
    }

    #productSearch {
        padding-left: 48px;
        height: 48px;
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        font-size: 14px;
        background-color: #F9FAFB;
        transition: all 0.2s ease;
    }

    #productSearch:focus {
        background-color: #FFFFFF;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    /* Custom Tabs Navigation */
    .tabs-nav {
        display: flex;
        background-color: #F3F4F6;
        padding: 6px;
        border-radius: 16px;
        gap: 4px;
    }

    .tab-btn {
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        color: var(--text-muted);
        background: transparent;
        border: none;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        outline: none;
    }

    .tab-btn:hover {
        color: var(--text-main);
    }

    .tab-btn.active {
        background-color: #FFFFFF;
        color: var(--primary);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    /* Tab Content visibility */
    .tab-content {
        display: none;
    }

    .tab-content.active-content {
        display: block;
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Premium Table Styling */
    .table-container {
        width: 100%;
        overflow-x: auto;
        border-radius: 16px;
        border: 1px solid #E5E7EB;
    }

    .report-table {
        min-width: 900px;
    }

    .report-table th {
        background-color: #F9FAFB;
        color: #374151;
        font-size: 12px;
        font-weight: 700;
        padding: 18px 20px;
        border-bottom: 2px solid #E5E7EB;
        line-height: 1.5;
    }

    .report-table td {
        padding: 18px 20px;
        border-bottom: 1px solid #F3F4F6;
        vertical-align: middle;
        transition: background-color 0.15s ease;
    }

    .report-table tr:hover td {
        background-color: #FAF5FF; /* Subtle hover color change */
    }

    /* Premium Badges */
    .badge-premium {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        letter-spacing: 0.03em;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
    }

    .badge-a {
        background-color: #EFF6FF;
        color: #1E40AF;
        border: 1px solid #BFDBFE;
    }

    .badge-b {
        background-color: #FFFBEB;
        color: #92400E;
        border: 1px solid #FDE68A;
    }

    .badge-c {
        background-color: #F9FAFB;
        color: #4B5563;
        border: 1px solid #E5E7EB;
    }

    /* Policies cards */
    .policy-wrapper {
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.5;
    }

    .policy-a {
        background-color: #F0FDF4;
        color: #166534;
        border-left: 4px solid #22C55E;
    }

    .policy-b {
        background-color: #FFFBEB;
        color: #92400E;
        border-left: 4px solid #F59E0B;
    }

    .policy-c {
        background-color: #F9FAFB;
        color: #374151;
        border-left: 4px solid #6B7280;
    }
</style>
@endsection

@section('scripts')
<script>
    // Tab switching functionality
    function switchTab(evt, tabId) {
        // Hide all tab contents
        const contents = document.getElementsByClassName("tab-content");
        for (let i = 0; i < contents.length; i++) {
            contents[i].classList.remove("active-content");
        }

        // Deactivate all tab buttons
        const tabBtns = document.getElementsByClassName("tab-btn");
        for (let i = 0; i < tabBtns.length; i++) {
            tabBtns[i].classList.remove("active");
        }

        // Show the current tab content and activate the current button
        document.getElementById(tabId).classList.add("active-content");
        evt.currentTarget.classList.add("active");

        // Clear the search filter on tab switch for smooth user experience
        document.getElementById("productSearch").value = "";
        filterTables();
    }

    // Dynamic Search Filtering
    function filterTables() {
        const input = document.getElementById("productSearch");
        const filter = input.value.toUpperCase();
        
        // Filter table 1
        const tr1 = document.querySelectorAll("#tableBody1 .product-row");
        tr1.forEach(row => {
            const nameEl = row.querySelector(".product-name");
            if (nameEl) {
                const textVal = nameEl.textContent || nameEl.innerText;
                if (textVal.toUpperCase().indexOf(filter) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        });

        // Filter table 2
        const tr2 = document.querySelectorAll("#tableBody2 .product-row");
        tr2.forEach(row => {
            const nameEl = row.querySelector(".product-name");
            if (nameEl) {
                const textVal = nameEl.textContent || nameEl.innerText;
                if (textVal.toUpperCase().indexOf(filter) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        });
    }
</script>
@endsection
