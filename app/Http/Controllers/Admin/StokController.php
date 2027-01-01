<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokController extends Controller
{
    public function index(Request $request): View
    {
        $daftarProduk = Produk::with('kategori')->orderBy('id_produk')->get();
        $selectedId = $request->query('produk');

        $selectedProduk = $selectedId
            ? $daftarProduk->firstWhere('id_produk', (int) $selectedId)
            : $daftarProduk->first();

        return view('admin.stok.index', [
            'daftarProduk' => $daftarProduk,
            'selectedProduk' => $selectedProduk,
        ]);
    }

    public function edit(int $id): View
    {
        $daftarProduk = Produk::with('kategori')->orderBy('id_produk')->get();
        $selectedProduk = Produk::with('kategori')->findOrFail($id);

        return view('admin.stok.index', [
            'daftarProduk' => $daftarProduk,
            'selectedProduk' => $selectedProduk,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'stok.min' => 'Jumlah stok harus nol atau lebih.',
        ]);

        $produk->updateStok((int) $validated['stok']);

        return redirect()
            ->route('admin.stok.edit', $produk->id_produk)
            ->with('success', "Stok \"{$produk->nama_produk}\" diperbarui menjadi {$produk->stok} unit ({$produk->getStatusKetersediaan()}).");
    }
}
