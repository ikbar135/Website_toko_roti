@extends('layouts.app')

@section('title', 'Edit Penjualan - Toko Penjualan Ikbar')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-pencil"></i> Edit Penjualan</h1>
    <a href="{{ route('penjualans.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('penjualans.update', $penjualan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="produk_id" class="form-label">Produk <span class="text-danger">*</span></label>
                <select class="form-select @error('produk_id') is-invalid @enderror" 
                        id="produk_id" 
                        name="produk_id" 
                        required>
                    <option value="">Pilih Produk</option>
                    @foreach($produks as $produk)
                        <option value="{{ $produk->id }}" 
                                data-harga="{{ $produk->harga }}" 
                                data-stok="{{ $produk->id == $penjualan->produk_id ? $produk->stok + $penjualan->jumlah : $produk->stok }}"
                                {{ old('produk_id', $penjualan->produk_id) == $produk->id ? 'selected' : '' }}>
                            {{ $produk->nama_produk }} - Rp {{ number_format($produk->harga, 0, ',', '.') }} 
                            (Stok: {{ $produk->id == $penjualan->produk_id ? $produk->stok + $penjualan->jumlah : $produk->stok }})
                        </option>
                    @endforeach
                </select>
                @error('produk_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                <input type="number" 
                       class="form-control @error('jumlah') is-invalid @enderror" 
                       id="jumlah" 
                       name="jumlah" 
                       value="{{ old('jumlah', $penjualan->jumlah) }}" 
                       min="1" 
                       required>
                @error('jumlah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted" id="stok-info"></small>
            </div>

            <div class="mb-3">
                <label for="tanggal_penjualan" class="form-label">Tanggal Penjualan <span class="text-danger">*</span></label>
                <input type="date" 
                       class="form-control @error('tanggal_penjualan') is-invalid @enderror" 
                       id="tanggal_penjualan" 
                       name="tanggal_penjualan" 
                       value="{{ old('tanggal_penjualan', $penjualan->tanggal_penjualan->format('Y-m-d')) }}" 
                       required>
                @error('tanggal_penjualan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info">
                <strong>Total Harga: </strong><span id="total-harga">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</span>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById('produk_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga') || 0;
        const stok = selectedOption.getAttribute('data-stok') || 0;
        
        document.getElementById('stok-info').textContent = 'Stok tersedia: ' + stok;
        document.getElementById('jumlah').max = stok;
        
        calculateTotal();
    });

    document.getElementById('jumlah').addEventListener('input', calculateTotal);

    function calculateTotal() {
        const produkSelect = document.getElementById('produk_id');
        const jumlah = document.getElementById('jumlah').value || 0;
        const selectedOption = produkSelect.options[produkSelect.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga') || 0;
        
        const total = harga * jumlah;
        document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Initialize on page load
    document.getElementById('produk_id').dispatchEvent(new Event('change'));
</script>
@endsection
