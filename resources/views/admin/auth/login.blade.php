<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin — ArtoInvent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f7f0] text-[#193d30] antialiased">
    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
        {{-- Left Brand Panel --}}
        <aside class="hidden flex-col justify-between bg-[#123f30] p-12 text-white lg:col-span-5 lg:flex">
            <div>
                <img src="{{ asset('images/logo-artoinvent.png') }}" alt="Logo ArtoInvent" class="h-32 w-auto object-contain">
                <div class="mt-6 h-[2px] w-[56px] bg-[#c6ad78]"></div>
                <h1 class="mt-8 font-serif text-[40px] leading-[1.3]">
                    Koleksi tertata.<br>
                    Informasi terjaga.
                </h1>
                <p class="mt-5 max-w-[420px] text-[16px] leading-relaxed text-[#dae4d8]">
                    Kelola produk dan persediaan dalam satu ruang kerja yang sederhana.
                </p>
            </div>

            <div class="mt-8 overflow-hidden rounded-[10px]">
                <img
                    src="{{ asset('images/produk/meja-sena.png') }}"
                    alt="Koleksi Meja Sena"
                    class="h-[240px] w-full object-cover"
                >
            </div>
        </aside>

        {{-- Right Login Form --}}
        <main class="flex flex-col justify-between px-6 py-10 sm:px-12 lg:col-span-7 lg:px-24 lg:py-16">
            <div>
                <a href="{{ route('katalog.index') }}" class="text-[13px] text-[#5f7065] transition hover:text-[#164b39]">
                    ← Kembali ke katalog
                </a>
            </div>

            <div class="mx-auto my-10 w-full max-w-[490px]">
                <p class="text-[11px] font-semibold tracking-wider text-[#8a713f] uppercase">
                    KHUSUS ADMIN
                </p>
                <h2 class="mt-2 font-serif text-[31px] text-[#193d30]">
                    Selamat datang kembali
                </h2>
                <p class="mt-1.5 text-[14px] text-[#5f7065]">
                    Masuk untuk mengelola katalog dan stok toko.
                </p>

                @if (session('status'))
                    <div class="mt-5 rounded-[6px] border border-[#b8d4be] bg-[#e8f2e9] px-4 py-3 text-[13px] text-[#346044]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-[6px] border border-[#e3c0bc] bg-[#fdf2f1] px-4 py-3 text-[13px] text-[#9b493e]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-7 space-y-5">
                    @csrf

                    <div>
                        <label for="username" class="block text-[13px] font-medium text-[#193d30]">
                            Username
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            maxlength="50"
                            required
                            autofocus
                            placeholder="Masukkan username"
                            class="mt-2 h-[48px] w-full rounded-[6px] border border-[#ccd9cc] bg-white px-3.5 text-[14px] text-[#193d30] placeholder-[#5f7065] focus:border-[#164b39] focus:outline-none"
                        >
                        <p class="mt-1.5 text-[11px] text-[#5f7065]">
                            Huruf kecil dan angka, maksimal 50 karakter.
                        </p>
                    </div>

                    <div>
                        <label for="password" class="block text-[13px] font-medium text-[#193d30]">
                            Password
                        </label>
                        <div class="relative mt-2">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                minlength="8"
                                required
                                placeholder="Masukkan password"
                                class="h-[48px] w-full rounded-[6px] border border-[#ccd9cc] bg-white pr-24 pl-3.5 text-[14px] text-[#193d30] placeholder-[#5f7065] focus:border-[#164b39] focus:outline-none"
                            >
                            <button
                                type="button"
                                id="btn-toggle-password"
                                class="absolute top-1/2 right-3.5 -translate-y-1/2 cursor-pointer text-[12px] font-medium text-[#123f30] hover:underline"
                            >
                                Tampilkan
                            </button>
                        </div>
                        <p class="mt-1.5 text-[11px] text-[#5f7065]">
                            Minimal 8 karakter.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="mt-2 flex h-[46px] w-full cursor-pointer items-center justify-center rounded-[7px] bg-[#123f30] text-[14px] font-semibold text-white transition hover:bg-[#164b39]"
                    >
                        Masuk ke administrasi →
                    </button>
                </form>

                <p class="mt-6 text-[12px] text-[#5f7065]">
                    Akses pengelolaan hanya untuk Admin yang terdaftar.
                </p>
            </div>

            <p class="text-[12px] text-[#5f7065]">
                Tidak perlu login untuk melihat katalog atau membuat desain.
            </p>
        </main>
    </div>

    <script>
        document.getElementById('btn-toggle-password')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        });
    </script>
</body>
</html>
