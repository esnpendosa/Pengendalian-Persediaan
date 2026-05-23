@extends('layouts.app')

@section('title', 'Input Data Jual')

@section('content')
<div class="card">
    <h3 style="margin-bottom: 24px;">Tambah Transaksi Harian</h3>
    <form action="{{ route('sale.store') }}" method="POST">
        @csrf
        <div class="grid" style="grid-template-columns: 2fr 1fr 1fr;">
            <div class="form-group">
                <label for="id_produk">ID Produk / Nama Produk</label>
                <select name="id_produk" id="id_produk" required>
                    <option value="">Pilih Produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id_produk }}">{{ $p->id_produk }} - {{ $p->nama_produk }} (Stok: {{ $p->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="jumlah">Jumlah Unit Terjual</label>
                <input type="number" name="jumlah" id="jumlah" min="1" required placeholder="0">
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>
        <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
            <button type="submit" class="btn btn-primary">
                + Tambah data penjualan
            </button>
        </div>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom: 16px;">Data Penjualan Terkini</h3>
    <table>
        <thead>
            <tr>
                <th>ID Barang</th>
                <th>Nama Produk</th>
                <th>Jumlah Unit Terjual</th>
                <th>Total Nilai Penjualan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $s)
                <tr>
                    <td>{{ $s->id_produk }}</td>
                    <td>{{ $s->product->nama_produk }}</td>
                    <td>{{ $s->jumlah }}</td>
                    <td>Rp {{ number_format($s->jumlah * $s->product->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $s->tanggal }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 32px;">Belum ada data penjualan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
