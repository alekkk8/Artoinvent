@extends('layouts.admin')

@section('title', 'Akun Admin — ArtoInvent')

@section('content')
    <h1 class="font-serif text-[30px] text-[#193d30]">Akun admin</h1>
    <p class="mt-1 text-[14px] text-[#5f7065]">
        Perbarui username dan password untuk masuk ke ruang kerja admin.
    </p>

    <div class="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Ubah Username --}}
        <section class="rounded-[10px] border border-[#d8e2d5] bg-white p-6 lg:col-span-6">
            <h2 class="font-serif text-[19px] text-[#193d30]">Ubah username</h2>
            <p class="mt-1 text-[13px] text-[#5f7065]">
                Username saat ini: <span class="font-semibold text-[#193d30]">{{ $admin->username }}</span>
            </p>

            <form method="POST" action="{{ route('admin.akun.username.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="username" class="block text-[13px] font-medium text-[#193d30]">
                        Username baru *
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username', $admin->username) }}"
                        maxlength="50"
                        required
                        class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                    <p class="mt-1 text-[11px] text-[#5f7065]">
                        Huruf kecil dan angka, maksimal 50 karakter.
                    </p>
                </div>

                <div>
                    <label for="password_konfirmasi" class="block text-[13px] font-medium text-[#193d30]">
                        Password saat ini *
                    </label>
                    <input
                        type="password"
                        id="password_konfirmasi"
                        name="password_konfirmasi"
                        required
                        placeholder="Konfirmasi dengan password saat ini"
                        class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="h-[46px] w-full cursor-pointer rounded-[7px] bg-[#164b39] text-[14px] font-semibold text-white transition hover:bg-[#123f30]"
                >
                    Simpan username baru
                </button>
            </form>
        </section>

        {{-- Ubah Password --}}
        <section class="rounded-[10px] border border-[#d8e2d5] bg-white p-6 lg:col-span-6">
            <h2 class="font-serif text-[19px] text-[#193d30]">Ubah password</h2>
            <p class="mt-1 text-[13px] text-[#5f7065]">
                Gunakan minimal 8 karakter untuk menjaga keamanan akun.
            </p>

            <form method="POST" action="{{ route('admin.akun.password.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="password_saat_ini" class="block text-[13px] font-medium text-[#193d30]">
                        Password saat ini *
                    </label>
                    <input
                        type="password"
                        id="password_saat_ini"
                        name="password_saat_ini"
                        required
                        placeholder="Masukkan password saat ini"
                        class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_baru" class="block text-[13px] font-medium text-[#193d30]">
                        Password baru *
                    </label>
                    <input
                        type="password"
                        id="password_baru"
                        name="password_baru"
                        minlength="8"
                        required
                        placeholder="Minimal 8 karakter"
                        class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_baru_confirmation" class="block text-[13px] font-medium text-[#193d30]">
                        Ulangi password baru *
                    </label>
                    <input
                        type="password"
                        id="password_baru_confirmation"
                        name="password_baru_confirmation"
                        minlength="8"
                        required
                        placeholder="Masukkan ulang password baru"
                        class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="h-[46px] w-full cursor-pointer rounded-[7px] bg-[#123f30] text-[14px] font-semibold text-white transition hover:bg-[#164b39]"
                >
                    Simpan password baru
                </button>
            </form>
        </section>
    </div>
@endsection
