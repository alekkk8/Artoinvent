<?php

namespace App\Http\Controllers\Desain;

use App\Http\Controllers\Controller;
use App\Models\DesainKustom;
use App\Models\TemplatDesain;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DesainKustomController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_templat' => ['required', 'integer', 'exists:templat_desain,id_templat'],
            'nama_rancangan' => ['nullable', 'string', 'max:100'],
            'konfigurasi_desain' => ['required', 'string'],
        ], [
            'id_templat.required' => 'Templat desain wajib dipilih.',
            'id_templat.exists' => 'Templat desain tidak ditemukan.',
            'nama_rancangan.max' => 'Nama rancangan maksimal 100 karakter.',
            'konfigurasi_desain.required' => 'Konfigurasi desain tidak tersedia.',
        ]);

        $templat = TemplatDesain::where('status_aktif', true)->find($validated['id_templat']);
        if (! $templat) {
            throw ValidationException::withMessages([
                'id_templat' => 'Templat desain tidak aktif atau tidak tersedia.',
            ]);
        }

        $konfig = json_decode($validated['konfigurasi_desain'], true);
        if (! is_array($konfig)) {
            throw ValidationException::withMessages([
                'konfigurasi_desain' => 'Format konfigurasi desain tidak valid.',
            ]);
        }

        $default = $templat->getKonfigurasi();
        $ukuranBounds = $default['ukuran'] ?? [];
        $allowedColors = collect($default['warna_tersedia'] ?? [])->pluck('id')->all();
        $allowedComponents = collect($default['komponen_tersedia'] ?? [])->pluck('id')->all();

        foreach (['panjang', 'lebar', 'tinggi'] as $dim) {
            $val = $konfig['ukuran'][$dim] ?? null;
            if (! is_numeric($val)) {
                throw ValidationException::withMessages([
                    'konfigurasi_desain' => "Ukuran {$dim} harus berupa angka.",
                ]);
            }
            $min = $ukuranBounds[$dim]['min'] ?? 1;
            $max = $ukuranBounds[$dim]['max'] ?? 500;
            if ($val < $min || $val > $max) {
                throw ValidationException::withMessages([
                    'konfigurasi_desain' => "Ukuran {$dim} harus berada di antara {$min} cm dan {$max} cm.",
                ]);
            }
        }

        $warna = $konfig['warna'] ?? '';
        if (! in_array($warna, $allowedColors, true)) {
            throw ValidationException::withMessages([
                'konfigurasi_desain' => 'Pilihan warna tidak tersedia pada templat ini.',
            ]);
        }

        $komponen = $konfig['komponen'] ?? [];
        if (! is_array($komponen)) {
            throw ValidationException::withMessages([
                'konfigurasi_desain' => 'Format komponen desain tidak valid.',
            ]);
        }
        foreach ($komponen as $k) {
            if (! in_array($k, $allowedComponents, true)) {
                throw ValidationException::withMessages([
                    'konfigurasi_desain' => 'Terdapat komponen yang tidak didukung oleh templat ini.',
                ]);
            }
        }

        $desain = DesainKustom::create([
            'id_templat' => $templat->id_templat,
            'token_tautan' => DesainKustom::generateToken(),
            'nama_rancangan' => trim((string) ($validated['nama_rancangan'] ?? '')) ?: $templat->nama_templat.' kustom',
            'konfigurasi_desain' => [
                'bentuk' => $default['bentuk'] ?? 'meja_makan',
                'ukuran' => [
                    'panjang' => (int) $konfig['ukuran']['panjang'],
                    'lebar' => (int) $konfig['ukuran']['lebar'],
                    'tinggi' => (int) $konfig['ukuran']['tinggi'],
                ],
                'warna' => $warna,
                'komponen' => array_values(array_unique($komponen)),
            ],
        ]);

        return redirect()
            ->route('desain.show', $desain->token_tautan)
            ->with('saved', true);
    }

    public function showByToken(string $token): View
    {
        $desain = DesainKustom::with('templat.kategori')
            ->where('token_tautan', $token)
            ->firstOrFail();

        return view('desain.tersimpan', [
            'desain' => $desain,
            'templat' => $desain->templat,
        ]);
    }
}
