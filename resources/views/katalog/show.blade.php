@extends('layouts.app')

@section('title', $produk->nama_produk . ' — ArtoInvent')

@section('content')
    <nav class="text-[12px] text-[#5f7065]">
        <a href="{{ route('katalog.index') }}" class="hover:text-[#164b39]">Katalog</a>
        <span class="mx-2">/</span>
        <a href="{{ route('katalog.index', ['kategori' => $produk->kategori?->slug]) }}" class="hover:text-[#164b39]">
            {{ $produk->kategori?->nama_kategori }}
        </a>
        <span class="mx-2">/</span>
        <span class="text-[#193d30]">{{ $produk->nama_produk }}</span>
    </nav>

    <section class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-[12px] border border-[#dce4d8] bg-white">
                <img
                    src="{{ $produk->foto_url }}"
                    alt="{{ $produk->nama_produk }}"
                    class="h-[300px] w-full object-cover sm:h-[460px]"
                >
            </div>
        </div>

        <div class="lg:col-span-6">
            <p class="text-[11px] font-semibold tracking-wider text-[#8a713f] uppercase">
                {{ $produk->kategori?->nama_kategori }}
            </p>
            <h1 class="mt-2 font-serif text-[32px] leading-[1.3] text-[#193d30] sm:text-[42px]">
                {{ $produk->nama_produk }}
            </h1>

            <div class="mt-4">
                <x-status-ketersediaan :stok="$produk->stok" class="px-3 py-1.5 text-[12px]" />
            </div>

            <p class="mt-6 text-[28px] font-semibold text-[#193d30] sm:text-[30px]">
                {{ $produk->formatted_harga }}
            </p>

            <div class="mt-8 border-t border-[#e5ebe1] pt-6">
                <h2 class="text-[17px] font-semibold text-[#193d30]">Deskripsi produk</h2>
                <p class="mt-3 text-[15px] leading-relaxed text-[#5f7065]">
                    {{ $produk->deskripsi ?: 'Furnitur berkualitas dari Mebel Artojati Jaya Furniture.' }}
                </p>
            </div>

            <div class="mt-8">
                @php
                    $pesanWa = "Halo Mebel Artojati Jaya Furniture, saya tertarik dengan produk \"{$produk->nama_produk}\" ({$produk->formatted_harga}, status: {$produk->getStatusKetersediaan()}). Mohon informasi lebih lanjut.";
                @endphp
                <x-whatsapp-link
                    :pesan="$pesanWa"
                    label="Tanyakan produk via WhatsApp ↗"
                    class="h-[46px] w-full"
                />
                <p class="mt-3 text-[12px] text-[#5f7065]">
                    Konsultasikan detail produk dan harga langsung dengan toko.
                </p>
            </div>

            <div class="mt-6">
                <a href="{{ route('katalog.index') }}" class="text-[13px] font-semibold text-[#164b39] hover:underline">
                    ← Kembali ke katalog
                </a>
            </div>
        </div>
    </section>

    {{-- CTA Desain Kustom --}}
    <section class="mt-12 flex flex-col justify-between gap-6 rounded-[12px] bg-[#123f30] p-6 sm:flex-row sm:items-center sm:p-8">
        <div>
            <h2 class="font-serif text-[24px] text-[#faf8ee]">Punya ukuran ruang yang berbeda?</h2>
            <p class="mt-1.5 text-[14px] text-[#d9e4da]">
                Mulai dari templat dan sesuaikan rancangan awal Anda.
            </p>
        </div>
        <a href="{{ route('desain.templat.index', ['kategori' => $produk->kategori?->slug]) }}"
           class="inline-flex h-[46px] shrink-0 items-center justify-center rounded-[6px] bg-[#d9c595] px-7 text-[14px] font-semibold text-[#173e30] transition hover:bg-[#cbb582]">
            Rancang furnitur 2D →
        </a>
    </section>
@endsection
