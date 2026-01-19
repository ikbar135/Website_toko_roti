@extends('layouts.app')

@section('title', 'Penjualan - Toko Penjualan Ikbar')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-cart-check"></i> Data Penjualan</h1>
    <a href="{{ route('penjualans.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Penjualan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Kasir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualans as $penjualan)
                        <tr>
                            <td>{{ $loop->iteration + ($penjualans->currentPage() - 1) * $penjualans->perPage() }}</td>
                            <td>{{ $penjualan->tanggal_penjualan->format('d/m/Y') }}</td>
                            <td>{{ $penjualan->produk->nama_produk }}</td>
                            <td>{{ $penjualan->jumlah }}</td>
                            <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $penjualan->user->name }}</td>
                            <td>
                                <a href="{{ route('penjualans.show', $penjualan) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('penjualans.edit', $penjualan) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('penjualans.destroy', $penjualan) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus penjualan ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data penjualan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $penjualans->links() }}
        </div>
    </div>
</div>
@endsection
