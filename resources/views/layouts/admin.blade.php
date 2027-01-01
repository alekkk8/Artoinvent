<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — ArtoInvent')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f7f0] text-[#193d30] antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar Desktop -->
        <aside class="hidden w-[232px] shrink-0 flex-col justify-between bg-[#123f30] px-4 py-5 text-white lg:flex">
            <div>
                <div class="mb-6 flex justify-center">
                    <a href="{{ route('admin.produk.index') }}">
                        <img src="{{ asset('images/logo-artoinvent.png') }}" alt="Logo ArtoInvent" class="h-24 w-auto object-contain">
                    </a>
                </div>

                <p class="mb-3 px-2 text-[10px] font-semibold tracking-wider text-[#d9c595] uppercase">
                    ADMINISTRASI TOKO
                </p>

                <nav class="space-y-2">
                    <a href="{{ route('admin.produk.index') }}"
                       class="flex h-[46px] items-center rounded-[6px] px-4 text-[14px] font-semibold transition {{ request()->routeIs('admin.produk.*') ? 'bg-[#2b5945] text-[#faf8ee]' : 'text-[#c3d3c1] hover:bg-[#1e4d3c] hover:text-white' }}">
                        Produk
                    </a>
                    <a href="{{ route('admin.stok.index') }}"
                       class="flex h-[46px] items-center rounded-[6px] px-4 text-[14px] font-semibold transition {{ request()->routeIs('admin.stok.*') ? 'bg-[#2b5945] text-[#faf8ee]' : 'text-[#c3d3c1] hover:bg-[#1e4d3c] hover:text-white' }}">
                        Stok inventaris
                    </a>
                    <a href="{{ route('admin.akun.edit') }}"
                       class="flex h-[46px] items-center rounded-[6px] px-4 text-[14px] font-semibold transition {{ request()->routeIs('admin.akun.*') ? 'bg-[#2b5945] text-[#faf8ee]' : 'text-[#c3d3c1] hover:bg-[#1e4d3c] hover:text-white' }}">
                        Akun admin
                    </a>
                </nav>
            </div>

            <div class="space-y-4 px-2 pt-8">
                <a href="{{ route('katalog.index') }}" target="_blank" class="block text-[13px] text-[#c3d3c1] transition hover:text-white">
                    Lihat katalog ↗
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="cursor-pointer text-[13px] font-medium text-[#e4c5af] transition hover:text-white">
                        Keluar
                    </button>
                </form>

                <div class="border-t border-white/10 pt-4 text-[12px] leading-relaxed text-[#c3d3c1]">
                    <p>Mebel Artojati</p>
                    <p>Jaya Furniture</p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-[76px] items-center justify-between border-b border-[#e5ebe1] bg-white px-4 sm:px-8 lg:px-10">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="btn-admin-menu"
                        class="inline-flex items-center rounded-[6px] border border-[#d7e1d5] px-3 py-1.5 text-[13px] font-semibold text-[#193d30] lg:hidden"
                    >
                        Menu
                    </button>
                    <span class="text-[14px] text-[#5f7065]">Ruang kerja admin</span>
                </div>

                <div class="text-[12px] text-[#5f7065]">
                    {{ Auth::guard('admin')->user()?->username ?? 'Admin toko' }} · Sesi aktif
                </div>
            </header>

            <!-- Mobile Admin Drawer -->
            <div id="admin-mobile-menu" class="hidden border-b border-[#2b5945] bg-[#123f30] px-4 py-4 text-white lg:hidden">
                <nav class="flex flex-col gap-2">
                    <a href="{{ route('admin.produk.index') }}" class="rounded-[6px] px-3 py-2 text-[14px] font-semibold {{ request()->routeIs('admin.produk.*') ? 'bg-[#2b5945] text-[#faf8ee]' : 'text-[#c3d3c1]' }}">
                        Produk
                    </a>
                    <a href="{{ route('admin.stok.index') }}" class="rounded-[6px] px-3 py-2 text-[14px] font-semibold {{ request()->routeIs('admin.stok.*') ? 'bg-[#2b5945] text-[#faf8ee]' : 'text-[#c3d3c1]' }}">
                        Stok inventaris
                    </a>
                    <a href="{{ route('admin.akun.edit') }}" class="rounded-[6px] px-3 py-2 text-[14px] font-semibold {{ request()->routeIs('admin.akun.*') ? 'bg-[#2b5945] text-[#faf8ee]' : 'text-[#c3d3c1]' }}">
                        Akun admin
                    </a>
                    <a href="{{ route('katalog.index') }}" target="_blank" class="px-3 py-2 text-[13px] text-[#c3d3c1]">
                        Lihat katalog ↗
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="px-3 py-1">
                        @csrf
                        <button type="submit" class="text-[13px] font-medium text-[#e4c5af]">Keluar</button>
                    </form>
                </nav>
            </div>

            <main class="flex-1 px-4 py-6 sm:px-8 lg:px-10">
                @if (session('success'))
                    <div class="mb-6 rounded-[8px] border border-[#b8d4be] bg-[#e8f2e9] px-4 py-3 text-[13px] font-medium text-[#346044]">
                        ✓ {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-[8px] border border-[#e3c0bc] bg-[#fdf2f1] px-4 py-3 text-[13px] text-[#9b493e]">
                        <p class="font-semibold">Terdapat kesalahan pada data yang dimasukkan:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.getElementById('btn-admin-menu')?.addEventListener('click', function () {
            document.getElementById('admin-mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
