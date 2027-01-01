<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FotoProdukController extends Controller
{
    public function edit(int $id): View
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        return view('admin.produk.foto', [
            'produk' => $produk,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Pilih berkas foto terlebih dahulu.',
            'foto.image' => 'Berkas yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $this->hapusFotoLama($produk->foto_path);
        $path = $this->simpanFoto($request);
        $produk->updateFotoPath($path);

        return redirect()
            ->route('admin.produk.foto.edit', $produk->id_produk)
            ->with('success', 'Foto produk berhasil diperbarui.');
    }

    protected function simpanFoto(Request $request): string
    {
        return $request->file('foto')->store('produk', 'public');
    }

    protected function hapusFotoLama(?string $path): bool
    {
        if ($path && ! str_starts_with($path, 'images/') && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }
}
