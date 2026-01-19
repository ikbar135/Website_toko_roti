<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualans = Penjualan::with(['produk', 'user'])->latest()->paginate(10);
        return view('penjualans.index', compact('penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produks = Produk::all();
        return view('penjualans.create', compact('produks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_penjualan' => 'required|date',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        
        if ($produk->stok < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $produk->stok]);
        }

        $totalHarga = $produk->harga * $request->jumlah;

        Penjualan::create([
            'user_id' => Auth::id(),
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $totalHarga,
            'tanggal_penjualan' => $request->tanggal_penjualan,
        ]);

        // Update stok produk
        $produk->stok -= $request->jumlah;
        $produk->save();

        return redirect()->route('penjualans.index')
            ->with('success', 'Penjualan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['produk', 'user']);
        return view('penjualans.show', compact('penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penjualan $penjualan)
    {
        $produks = Produk::all();
        return view('penjualans.edit', compact('penjualan', 'produks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_penjualan' => 'required|date',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $jumlahLama = $penjualan->jumlah;
        $stokKembali = $penjualan->produk->stok + $jumlahLama;

        if ($request->produk_id == $penjualan->produk_id) {
            $stokTersedia = $stokKembali;
        } else {
            $stokTersedia = $produk->stok;
            // Kembalikan stok produk lama
            $penjualan->produk->stok += $jumlahLama;
            $penjualan->produk->save();
        }

        if ($stokTersedia < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $stokTersedia]);
        }

        $totalHarga = $produk->harga * $request->jumlah;

        $penjualan->update([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $totalHarga,
            'tanggal_penjualan' => $request->tanggal_penjualan,
        ]);

        // Update stok produk
        if ($request->produk_id == $penjualan->produk_id) {
            $produk->stok = $stokKembali - $request->jumlah;
        } else {
            $produk->stok -= $request->jumlah;
        }
        $produk->save();

        return redirect()->route('penjualans.index')
            ->with('success', 'Penjualan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penjualan $penjualan)
    {
        // Kembalikan stok
        $produk = $penjualan->produk;
        $produk->stok += $penjualan->jumlah;
        $produk->save();

        $penjualan->delete();

        return redirect()->route('penjualans.index')
            ->with('success', 'Penjualan berhasil dihapus.');
    }
}
