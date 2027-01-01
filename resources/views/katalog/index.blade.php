@extends('layouts.app')

@section('title', 'Katalog Furnitur — ArtoInvent')

@section('content')
    {{-- Hero Banner --}}
    @if (!$activeKategori && $search === '')
        <section class="overflow-hidden rounded-[14px] bg-[#123f30] p-6 sm:p-8 lg:grid lg:grid-cols-12 lg:items-center lg:gap-8 lg:p-8">
        <div class="lg:col-span-7">
            <p class="text-[11px] font-semibold tracking-[1.5px] text-[#d7c396] uppercase">
                KOLEKSI ARTOJATI
            </p>
            <h1 class="mt-3 font-serif text-[28px] leading-[1.35] text-[#faf8ee] sm:text-[36px]">
                Ruang yang nyaman,<br>
                dimulai dari pilihan yang tepat.
            </h1>
            <p class="mt-4 max-w-[600px] text-[15px] leading-relaxed text-[#d8e3d7]">
                Temukan furnitur untuk rumah Anda, atau rancang sendiri sesuai kebutuhan.
            </p>
            <div class="mt-6">
                <a href="{{ route('desain.templat.index') }}"
                   class="inline-flex h-[44px] items-center justify-center rounded-[6px] bg-[#d9c595] px-7 text-[14px] font-semibold text-[#173e30] transition hover:bg-[#cbb582]">
                    Buat desain 2D →
                </a>
            </div>
        </div>

        @if ($featuredProduk)
            <div class="mt-6 lg:col-span-5 lg:mt-0">
                <a href="{{ route('katalog.show', $featuredProduk->id_produk) }}" class="block overflow-hidden rounded-[8px]">
                    <img
                        src="{{ $featuredProduk->foto_url }}"
                        alt="{{ $featuredProduk->nama_produk }}"
                        class="h-[220px] w-full object-cover sm:h-[278px]"
                    >
                </a>
            </div>
        @endif
        </section>
    @endif

    {{-- Header Katalog & Search --}}
    <section class="mt-9 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h2 class="font-serif text-[25px] text-[#193d30]">Jelajahi koleksi</h2>
            <p class="mt-1 text-[14px] text-[#5f7065]">
                Enam kategori, beragam pilihan untuk setiap ruang.
            </p>
        </div>

        <form method="GET" action="{{ route('katalog.index') }}" class="flex w-full max-w-[424px] gap-2">
            @if ($activeKategori)
                <input type="hidden" name="kategori" value="{{ $activeKategori->slug }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama furnitur…"
                class="h-[46px] w-full rounded-[6px] border border-[#dce4d8] bg-white px-4 text-[14px] text-[#193d30] placeholder-[#5f7065] focus:border-[#164b39] focus:outline-none"
            >
            @if ($search !== '')
                <a href="{{ route('katalog.index', $activeKategori ? ['kategori' => $activeKategori->slug] : []) }}"
                   class="inline-flex h-[46px] shrink-0 items-center rounded-[6px] bg-[#e9efe6] px-4 text-[13px] font-semibold text-[#193d30]">
                    Reset
                </a>
            @endif
        </form>
    </section>

    {{-- Filter Kategori --}}
    <section class="mt-5 flex flex-wrap gap-2.5">
        <a href="{{ route('katalog.index', $search !== '' ? ['q' => $search] : []) }}"
           class="inline-flex h-[44px] items-center justify-center rounded-[6px] px-5 text-[14px] font-semibold transition {{ !$activeKategori ? 'bg-[#164b39] text-white' : 'bg-[#e9efe6] text-[#193d30] hover:bg-[#dce6d8]' }}">
            Semua
        </a>
        @foreach ($kategories as $kat)
            <a href="{{ route('katalog.index', array_filter(['kategori' => $kat->slug, 'q' => $search])) }}"
               class="inline-flex h-[44px] items-center justify-center rounded-[6px] px-5 text-[14px] font-semibold transition {{ $activeKategori?->id_kategori === $kat->id_kategori ? 'bg-[#164b39] text-white' : 'bg-[#e9efe6] text-[#193d30] hover:bg-[#dce6d8]' }}">
                {{ $kat->nama_kategori }}
            </a>
        @endforeach
    </section>

    {{-- Meta info --}}
    <div class="mt-5 flex flex-col justify-between gap-2 text-[12px] text-[#5f7065] sm:flex-row sm:items-center">
        <span>{{ $produk->count() }} produk ditampilkan</span>
        <span>Status ketersediaan diperbarui oleh toko.</span>
    </div>

    {{-- Product Grid --}}
    @if ($produk->isEmpty())
        <div class="mt-6 rounded-[12px] border border-[#dce4d8] bg-white p-10 text-center">
            <p class="font-serif text-[20px] text-[#193d30]">Belum ada produk yang sesuai</p>
            <p class="mt-2 text-[14px] text-[#5f7065]">
                Coba pilih kategori lain atau hapus kata kunci pencarian.
            </p>
            <a href="{{ route('katalog.index') }}" class="mt-5 inline-flex h-[42px] items-center rounded-[6px] bg-[#164b39] px-5 text-[13px] font-semibold text-white">
                Tampilkan semua produk
            </a>
        </div>
    @else
        <section class="mt-5 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($produk as $item)
                <a href="{{ route('katalog.show', $item->id_produk) }}"
                   class="group flex flex-col overflow-hidden rounded-[12px] border border-[#dce4d8] bg-white transition hover:border-[#164b39]/40 hover:shadow-sm">
                    <div class="h-[190px] w-full overflow-hidden bg-[#eef1e8]">
                        <img
                            src="{{ $item->foto_url }}"
                            alt="{{ $item->nama_produk }}"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                        >
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-4">
                        <div>
                            <p class="text-[10px] font-semibold tracking-wider text-[#5f7065] uppercase">
                                {{ $item->kategori?->nama_kategori }}
                            </p>
                            <h3 class="mt-1 font-serif text-[18px] text-[#193d30]">
                                {{ $item->nama_produk }}
                            </h3>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-2">
                            <span class="text-[14px] font-medium text-[#193d30]">
                                {{ $item->formatted_harga }}
                            </span>
                            <x-status-ketersediaan :stok="$item->stok" />
                        </div>
                    </div>
                </a>
            @endforeach
        </section>
    @endif
@endsection
