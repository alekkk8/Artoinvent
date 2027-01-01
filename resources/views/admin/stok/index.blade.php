@extends('layouts.admin')

@section('title', 'Stok Inventaris — Admin ArtoInvent')

@section('content')
    <h1 class="font-serif text-[30px] text-[#193d30]">Stok inventaris</h1>
    <p class="mt-1 text-[14px] text-[#5f7065]">
        Perbarui jumlah aktual. Status pada katalog mengikuti stok yang tersimpan.
    </p>

    <div class="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Daftar Produk --}}
        <section class="rounded-[10px] border border-[#d8e2d5] bg-white p-5 lg:col-span-7">
            <h2 class="font-serif text-[19px] text-[#193d30]">Pilih produk</h2>

            <div class="mt-4 space-y-2">
                @forelse ($daftarProduk as $item)
                    @php
                        $isSelected = $selectedProduk && $selectedProduk->id_produk === $item->id_produk;
                    @endphp
                    <a href="{{ route('admin.stok.edit', $item->id_produk) }}"
                       class="flex items-center justify-between rounded-[6px] px-4 py-3 transition {{ $isSelected ? 'bg-[#e9efe6]' : 'bg-white hover:bg-[#fafbf7]' }}">
                        <div>
                            <p class="text-[14px] font-medium text-[#193d30]">{{ $item->nama_produk }}</p>
                            <p class="mt-0.5 text-[11px] {{ $item->isTersedia() ? 'text-[#346044]' : 'text-[#815d3d]' }}">
                                {{ $item->getStatusKetersediaan() }}
                            </p>
                        </div>
                        <span class="text-[14px] font-semibold text-[#193d30]">{{ $item->stok }} unit</span>
                    </a>
                @empty
                    <p class="py-6 text-center text-[13px] text-[#5f7065]">Belum ada produk dalam inventaris.</p>
                @endforelse
            </div>
        </section>

        {{-- Form Ubah Stok --}}
        <aside class="lg:col-span-5">
            @if ($selectedProduk)
                <form method="POST" action="{{ route('admin.stok.update', $selectedProduk->id_produk) }}" class="rounded-[10px] border border-[#d8e2d5] bg-white p-6">
                    @csrf
                    @method('PUT')

                    <p class="text-[11px] font-semibold tracking-wider text-[#8a713f] uppercase">
                        {{ $selectedProduk->kategori?->nama_kategori }}
                    </p>
                    <h2 class="mt-2 font-serif text-[22px] text-[#193d30]">
                        {{ $selectedProduk->nama_produk }}
                    </h2>

                    <div class="mt-4 flex items-center justify-between rounded-[8px] bg-[#f7f7f0] px-4 py-3 text-[13px]">
                        <span class="text-[#5f7065]">Status saat ini</span>
                        <x-status-ketersediaan :stok="$selectedProduk->stok" />
                    </div>

                    <div class="mt-5">
                        <label for="stok" class="block text-[13px] font-medium text-[#193d30]">
                            Jumlah stok baru (unit) *
                        </label>
                        <input
                            type="number"
                            id="stok"
                            name="stok"
                            min="0"
                            step="1"
                            required
                            value="{{ old('stok', $selectedProduk->stok) }}"
                            class="mt-2 h-[48px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-4 text-[16px] font-semibold text-[#193d30] focus:border-[#164b39] focus:outline-none"
                        >
                        <p class="mt-1.5 text-[11px] text-[#5f7065]">
                            Masukkan bilangan bulat 0 atau lebih. Stok &gt; 0 otomatis berstatus “Tersedia”, stok = 0 menjadi “Tidak Tersedia”.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="mt-6 h-[46px] w-full cursor-pointer rounded-[7px] bg-[#164b39] text-[14px] font-semibold text-white transition hover:bg-[#123f30]"
                    >
                        Simpan pembaruan stok
                    </button>
                </form>
            @endif
        </aside>
    </div>
@endsection
