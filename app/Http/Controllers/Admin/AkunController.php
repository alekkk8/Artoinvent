<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function edit(): View
    {
        return view('admin.akun.edit', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updateUsername(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $request->merge([
            'username' => strtolower(trim((string) $request->input('username'))),
        ]);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-z0-9]+$/',
                Rule::unique('admin', 'username')->ignore($admin->id_admin, 'id_admin'),
            ],
            'password_konfirmasi' => ['required', 'string'],
        ], [
            'username.required' => 'Username baru wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf kecil dan angka.',
            'username.unique' => 'Username tersebut sudah digunakan.',
            'password_konfirmasi.required' => 'Masukkan password saat ini untuk konfirmasi.',
        ]);

        if (! $admin->verifyCredentials($validated['password_konfirmasi'])) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['password_konfirmasi' => 'Password konfirmasi tidak sesuai.']);
        }

        $admin->username = $validated['username'];
        $admin->save();

        return redirect()
            ->route('admin.akun.edit')
            ->with('success', "Username berhasil diperbarui menjadi \"{$admin->username}\".");
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'password_saat_ini' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password_saat_ini.required' => 'Password saat ini wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! $admin->verifyCredentials($validated['password_saat_ini'])) {
            return back()->withErrors([
                'password_saat_ini' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $admin->password = $validated['password_baru'];
        $admin->save();

        return redirect()
            ->route('admin.akun.edit')
            ->with('success', 'Password login admin berhasil diperbarui.');
    }
}
