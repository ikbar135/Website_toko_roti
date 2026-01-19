@extends('layouts.app')

@section('title', 'Detail Produk - Toko Penjualan Ikbar')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-eye"></i> Detail Produk</h1>
    <a href="{{ route('produks.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <tr>
                <th width="200">Nama Produk</th>
                <td>{{ $produk->nama_produk }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $produk->kategori->nama_kategori }}</td>
            </tr>
            <tr>
                <th>Harga</th>
                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Stok</th>
                <td>
                    <span class="badge {{ $produk->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                        {{ $produk->stok }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $produk->deskripsi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Dibuat</th>
                <td>{{ $produk->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Diperbarui</th>
                <td>{{ $produk->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
        <div class="mt-3">
            <a href="{{ route('produks.edit', $produk) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
