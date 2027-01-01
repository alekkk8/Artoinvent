<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori');

        $query = Produk::with('kategori')->orderBy('id_produk');

        if ($search !== '') {
            $query->where('nama_produk', 'like', '%'.$search.'%');
        }

        if ($kategoriId !== null && $kategoriId !== '') {
            $query->where('id_kategori', (int) $kategoriId);
        }

        $produk = $query->get();
        $semuaProduk = Produk::all();
        $kategori = Kategori::getAllKategori();

        return view('admin.produk.index', [
            'produk' => $produk,
            'kategori' => $kategori,
            'totalProduk' => $semuaProduk->count(),
            'totalTersedia' => $semuaProduk->where('stok', '>', 0)->count(),
            'totalTidakTersedia' => $semuaProduk->where('stok', '<=', 0)->count(),
            'search' => $search,
            'selectedKategori' => $kategoriId,
        ]);
    }

    public function create(): View
    {
        return view('admin.produk.create', [
            'kategori' => Kategori::getAllKategori(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max' => 'Nama produk maksimal 100 karakter.',
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'id_kategori.exists' => 'Kategori produk tidak valid.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh bernilai negatif.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'stok.min' => 'Jumlah stok minimal 0.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('produk', 'public');
        }

        Produk::create([
            'id_admin' => Auth::guard('admin')->id(),
            'id_kategori' => (int) $validated['id_kategori'],
            'nama_produk' => $validated['nama_produk'],
            'harga' => $validated['harga'],
            'stok' => (int) $validated['stok'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto_path' => $fotoPath,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $produk = Produk::findOrFail($id);

        return view('admin.produk.edit', [
            'produk' => $produk,
            'kategori' => Kategori::getAllKategori(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max' => 'Nama produk maksimal 100 karakter.',
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'id_kategori.exists' => 'Kategori produk tidak valid.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh bernilai negatif.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'stok.min' => 'Jumlah stok minimal 0.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = $produk->foto_path;
        if ($request->hasFile('foto')) {
            if ($fotoPath && ! str_starts_with($fotoPath, 'images/') && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('produk', 'public');
        }

        $produk->update([
            'id_kategori' => (int) $validated['id_kategori'],
            'nama_produk' => $validated['nama_produk'],
            'harga' => $validated['harga'],
            'stok' => (int) $validated['stok'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto_path' => $fotoPath,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        if ($produk->foto_path && ! str_starts_with($produk->foto_path, 'images/') && Storage::disk('public')->exists($produk->foto_path)) {
            Storage::disk('public')->delete($produk->foto_path);
        }

        $nama = $produk->nama_produk;
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', "Produk \"{$nama}\" berhasil dihapus.");
    }
}
