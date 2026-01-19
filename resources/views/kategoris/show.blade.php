@extends('layouts.app')

@section('title', 'Detail Kategori - Toko Penjualan Ikbar')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-eye"></i> Detail Kategori</h1>
    <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <tr>
                <th width="200">Nama Kategori</th>
                <td>{{ $kategori->nama_kategori }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $kategori->deskripsi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Dibuat</th>
                <td>{{ $kategori->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Diperbarui</th>
                <td>{{ $kategori->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
        <div class="mt-3">
            <a href="{{ route('kategoris.edit', $kategori) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
