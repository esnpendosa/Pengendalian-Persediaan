@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
<div class="card">
    <h3 style="margin-bottom: 24px;">Tambah Produk Baru</h3>
    <form action="{{ route('product.store') }}" method="POST">
        @csrf
        <div class="grid" style="grid-template-columns: 2fr 1fr 1fr;">
            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input type="text" name="nama_produk" id="nama_produk" required placeholder="Contoh: Chicken Nugget 500g">
            </div>
            <div class="form-group">
                <label for="harga_jual">Harga Jual</label>
                <input type="number" name="harga_jual" id="harga_jual" min="0" required placeholder="0">
            </div>
            <div class="form-group">
                <label for="stok">Stok Awal</label>
                <input type="number" name="stok" id="stok" min="0" required placeholder="0">
            </div>
        </div>
        <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
            <button type="submit" class="btn btn-primary">
                Simpan Produk
            </button>
        </div>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom: 16px;">Daftar Produk</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga Jual</th>
                <th>Stok Saat Ini</th>
                <th>Terakhir Diupdate</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr>
                    <td>{{ $p->id_produk }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $p->stok }}</td>
                    <td>{{ $p->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 32px;">Belum ada produk terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
