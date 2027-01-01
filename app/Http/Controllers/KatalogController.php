<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriSlug = trim((string) $request->query('kategori', ''));

        $kategories = Kategori::getAllKategori();
        $activeKategori = $kategoriSlug !== '' ? $kategories->firstWhere('slug', $kategoriSlug) : null;

        $query = Produk::with('kategori')->orderBy('id_produk');

        if ($activeKategori) {
            $query->where('id_kategori', $activeKategori->id_kategori);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%');
            });
        }

        $produk = $query->get();
        $featuredProduk = Produk::with('kategori')->orderBy('id_produk')->first();

        return view('katalog.index', [
            'produk' => $produk,
            'kategories' => $kategories,
            'activeKategori' => $activeKategori,
            'search' => $search,
            'featuredProduk' => $featuredProduk,
        ]);
    }

    public function show(int $id): View
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        return view('katalog.show', [
            'produk' => $produk,
        ]);
    }
}
