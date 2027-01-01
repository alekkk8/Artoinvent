<?php

namespace App\Http\Controllers\Desain;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\TemplatDesain;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplatDesainController extends Controller
{
    public function index(Request $request): View
    {
        $kategories = Kategori::getAllKategori();
        $kategoriSlug = trim((string) $request->query('kategori', ''));

        $activeKategori = $kategoriSlug !== ''
            ? $kategories->firstWhere('slug', $kategoriSlug)
            : $kategories->first();

        $query = TemplatDesain::with('kategori')
            ->where('status_aktif', true)
            ->orderBy('id_templat');

        if ($activeKategori) {
            $query->where('id_kategori', $activeKategori->id_kategori);
        }

        $templat = $query->get();

        return view('desain.templat.index', [
            'kategories' => $kategories,
            'activeKategori' => $activeKategori,
            'templat' => $templat,
        ]);
    }
}
