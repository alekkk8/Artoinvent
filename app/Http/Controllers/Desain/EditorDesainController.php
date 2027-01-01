<?php

namespace App\Http\Controllers\Desain;

use App\Http\Controllers\Controller;
use App\Models\TemplatDesain;
use Illuminate\View\View;

class EditorDesainController extends Controller
{
    public function show(int $id): View
    {
        $templat = TemplatDesain::with('kategori')
            ->where('status_aktif', true)
            ->findOrFail($id);

        return view('desain.editor', [
            'templat' => $templat,
            'konfigurasi' => $templat->getKonfigurasi(),
        ]);
    }
}
