@php
    $namaToko = config('artoinvent.toko.nama', 'Mebel Artojati Jaya Furniture');
    $alamatToko = config('artoinvent.toko.alamat', 'Janggan Rejo RT.03/RW.02, Mlese, Cawas, Klaten, Jawa Tengah');
    $kategoriLinks = [
        ['label' => 'Meja', 'slug' => 'meja'],
        ['label' => 'Kursi', 'slug' => 'kursi'],
        ['label' => 'Lemari', 'slug' => 'lemari'],
        ['label' => 'Rak', 'slug' => 'rak'],
        ['label' => 'Tempat tidur', 'slug' => 'tempat-tidur'],
        ['label' => 'Ayunan', 'slug' => 'ayunan'],
    ];
@endphp

<footer class="mt-12 border-t border-[#235442] bg-[#123f30] text-[#d8e3d7]">
    <div class="mx-auto max-w-[1366px] px-4 py-12 sm:px-8 lg:px-16">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
            {{-- Brand & Deskripsi --}}
            <div class="lg:col-span-4">
                <a href="{{ route('katalog.index') }}" class="inline-flex items-center">
                    <img src="{{ asset('images/logo-artoinvent.png') }}" alt="Logo ArtoInvent" class="h-16 w-auto object-contain">
                </a>
                <p class="mt-4 font-serif text-[18px] text-[#faf8ee]">{{ $namaToko }}</p>
                <p class="mt-2 max-w-[340px] text-[13px] leading-relaxed text-[#c3d3c1]">
                    Katalog furnitur kayu pilihan dan studio rancangan awal 2D untuk membantu Anda merencanakan kebutuhan ruang sebelum konsultasi bersama toko.
                </p>
            </div>

            {{-- Navigasi --}}
            <div class="lg:col-span-2">
                <p class="text-[11px] font-semibold tracking-wider text-[#d9c595] uppercase">
                    Navigasi
                </p>
                <ul class="mt-4 space-y-2.5 text-[13px]">
                    <li>
                        <a href="{{ route('katalog.index') }}" class="text-[#d8e3d7] transition hover:text-white">
                            Katalog furnitur
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('desain.templat.index') }}" class="text-[#d8e3d7] transition hover:text-white">
                            Desain kustom 2D
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.login') }}" class="text-[#c3d3c1] transition hover:text-white">
                            Masuk admin
                        </a>
                    </li>
                </ul>
            </div>

            {{-- 6 Kategori Furnitur --}}
            <div class="lg:col-span-3">
                <p class="text-[11px] font-semibold tracking-wider text-[#d9c595] uppercase">
                    Kategori Furnitur
                </p>
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-[13px]">
                    @foreach ($kategoriLinks as $kat)
                        <li>
                            <a href="{{ route('katalog.index', ['kategori' => $kat['slug']]) }}"
                               class="text-[#d8e3d7] transition hover:text-white">
                                {{ $kat['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kontak & Lokasi --}}
            <div class="lg:col-span-3">
                <p class="text-[11px] font-semibold tracking-wider text-[#d9c595] uppercase">
                    Kontak &amp; Lokasi Toko
                </p>
                <p class="mt-4 text-[13px] leading-relaxed text-[#d8e3d7]">
                    {{ $alamatToko }}
                </p>
                <p class="mt-2.5 text-[13px] font-medium text-[#faf8ee]">
                    WhatsApp: 0813-2974-3621
                </p>
                <div class="mt-4">
                    <x-whatsapp-link
                        label="Konsultasi via WhatsApp ↗"
                        variant="secondary"
                        class="h-[42px] w-full text-[13px] sm:w-auto"
                    />
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col justify-between gap-3 border-t border-white/15 pt-6 text-[12px] text-[#c3d3c1] sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ $namaToko }} · Katalog &amp; konsultasi furnitur</p>
            <p>Kelayakan produksi, material, dan harga akhir dikonfirmasi oleh pihak toko.</p>
        </div>
    </div>
</footer>
