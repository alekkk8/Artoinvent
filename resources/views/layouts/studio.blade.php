<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Studio Desain 2D — ArtoInvent')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#f7f7f0] text-[#193d30] antialiased">
    <header class="bg-[#123f30] text-white">
        <div class="mx-auto flex h-[76px] max-w-[1366px] items-center justify-between px-4 sm:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('katalog.index') }}" class="flex items-center">
                    <img src="{{ asset('images/logo-artoinvent.png') }}" alt="Logo ArtoInvent" class="h-14 w-auto object-contain">
                </a>
                <span class="hidden text-[14px] text-[#d5e0d3] sm:inline">
                    @yield('studio-breadcrumb', 'Studio desain 2D')
                </span>
            </div>

            <div class="hidden items-center gap-5 sm:flex">
                <a href="{{ route('katalog.index') }}" class="text-[13px] font-medium text-[#d5e0d3] transition hover:text-white">
                    Katalog produk
                </a>
                <x-whatsapp-link label="Hubungi toko ↗" variant="secondary" class="h-[40px] px-4 text-[13px]" />
            </div>

            <button
                type="button"
                id="btn-studio-menu"
                class="text-[13px] font-semibold text-[#dae4d8] sm:hidden"
            >
                Menu
            </button>
        </div>

        <div id="studio-mobile-menu" class="hidden border-t border-white/15 px-4 py-3 sm:hidden">
            <div class="flex flex-col gap-2">
                <a href="{{ route('katalog.index') }}" class="py-1.5 text-[13px] text-[#d5e0d3]">Katalog produk</a>
                <a href="{{ route('desain.templat.index') }}" class="py-1.5 text-[13px] text-[#d5e0d3]">Pilih templat 2D</a>
                <x-whatsapp-link label="Hubungi toko ↗" variant="secondary" class="mt-1 w-full text-[13px]" />
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-[1366px] flex-1 px-4 py-6 sm:px-8">
        @yield('content')
    </main>

    <x-footer-pelanggan />

    <script>
        document.getElementById('btn-studio-menu')?.addEventListener('click', function () {
            document.getElementById('studio-mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
