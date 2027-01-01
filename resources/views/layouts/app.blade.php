<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ArtoInvent — Mebel Artojati Jaya Furniture')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#f7f7f0] text-[#193d30] antialiased">
    <header class="sticky top-0 z-30 border-b border-[#e5ebe1] bg-white">
        <div class="mx-auto flex h-[76px] max-w-[1366px] items-center justify-between px-4 sm:px-8 lg:px-16">
            <a href="{{ route('katalog.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-artoinvent.png') }}" alt="Logo ArtoInvent" class="h-14 w-auto object-contain">
            </a>

            <nav class="hidden items-center gap-8 md:flex">
                <a href="{{ route('katalog.index') }}"
                   class="text-[14px] transition {{ request()->routeIs('katalog.*', 'home') ? 'font-semibold text-[#164b39]' : 'font-normal text-[#193d30] hover:text-[#164b39]' }}">
                    Katalog
                </a>
                <a href="{{ route('desain.templat.index') }}"
                   class="text-[14px] transition {{ request()->routeIs('desain.*') ? 'font-semibold text-[#164b39]' : 'font-normal text-[#193d30] hover:text-[#164b39]' }}">
                    Desain kustom 2D
                </a>
                <a href="{{ route('admin.login') }}"
                   class="text-[14px] font-normal text-[#5f7065] transition hover:text-[#164b39]">
                    Masuk admin
                </a>
            </nav>

            <div class="hidden md:block">
                <x-whatsapp-link label="Hubungi toko ↗" class="h-[44px] px-6" />
            </div>

            <button
                type="button"
                id="btn-mobile-menu"
                class="inline-flex items-center rounded-[6px] border border-[#d7e1d5] px-3 py-2 text-[13px] font-semibold text-[#193d30] md:hidden"
                aria-expanded="false"
                aria-controls="mobile-menu-panel"
            >
                Menu
            </button>
        </div>

        <div id="mobile-menu-panel" class="hidden border-t border-[#e5ebe1] bg-white px-4 py-4 md:hidden">
            <div class="flex flex-col gap-3">
                <a href="{{ route('katalog.index') }}" class="rounded-[6px] px-3 py-2 text-[14px] {{ request()->routeIs('katalog.*', 'home') ? 'bg-[#e9efe6] font-semibold text-[#164b39]' : 'text-[#193d30]' }}">
                    Katalog
                </a>
                <a href="{{ route('desain.templat.index') }}" class="rounded-[6px] px-3 py-2 text-[14px] {{ request()->routeIs('desain.*') ? 'bg-[#e9efe6] font-semibold text-[#164b39]' : 'text-[#193d30]' }}">
                    Desain kustom 2D
                </a>
                <a href="{{ route('admin.login') }}" class="rounded-[6px] px-3 py-2 text-[14px] text-[#5f7065]">
                    Masuk admin
                </a>
                <x-whatsapp-link label="Hubungi toko ↗" class="w-full" />
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-[1366px] flex-1 px-4 py-6 sm:px-8 lg:px-16">
        @yield('content')
    </main>

    <x-footer-pelanggan />

    <script>
        document.getElementById('btn-mobile-menu')?.addEventListener('click', function () {
            const panel = document.getElementById('mobile-menu-panel');
            const isHidden = panel.classList.toggle('hidden');
            this.setAttribute('aria-expanded', String(!isHidden));
        });
    </script>
    @stack('scripts')
</body>
</html>
