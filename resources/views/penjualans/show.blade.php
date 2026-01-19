@extends('layouts.app')

@section('title', 'Detail Penjualan - Toko Penjualan Ikbar')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-eye"></i> Detail Penjualan</h1>
    <a href="{{ route('penjualans.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <tr>
                <th width="200">Tanggal Penjualan</th>
                <td>{{ $penjualan->tanggal_penjualan->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Produk</th>
                <td>{{ $penjualan->produk->nama_produk }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $penjualan->produk->kategori->nama_kategori }}</td>
            </tr>
            <tr>
                <th>Harga Satuan</th>
                <td>Rp {{ number_format($penjualan->produk->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Jumlah</th>
                <td>{{ $penjualan->jumlah }}</td>
            </tr>
            <tr>
                <th>Total Harga</th>
                <td><strong>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <th>Kasir</th>
                <td>{{ $penjualan->user->name }}</td>
            </tr>
            <tr>
                <th>Dibuat</th>
                <td>{{ $penjualan->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Diperbarui</th>
                <td>{{ $penjualan->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
        <div class="mt-3">
            <a href="{{ route('penjualans.edit', $penjualan) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
