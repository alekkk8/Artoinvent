@extends('layouts.app')

@section('title', 'Pilih Templat Desain 2D — ArtoInvent')

@section('content')
    <section class="rounded-[12px] bg-[#123f30] p-6 sm:p-8">
        <p class="text-[11px] font-semibold tracking-wider text-[#d9c595] uppercase">
            DESAIN KUSTOM / LANGKAH 01
        </p>
        <h1 class="mt-2 font-serif text-[28px] leading-[1.35] text-[#faf8ee] sm:text-[36px]">
            Mulai dari bentuk yang Anda suka.
        </h1>
        <p class="mt-2 text-[15px] text-[#d9e4da]">
            Pilih kategori dan templat. Anda dapat mengubah ukuran, warna, dan komponen yang tersedia.
        </p>
    </section>

    <div class="mt-6 flex flex-wrap items-center gap-3 text-[13px] font-medium text-[#164b39]">
        <span>01 Pilih templat</span>
        <span class="text-[#5f7065]">─────</span>
        <span class="text-[#5f7065]">02 Sesuaikan desain</span>
        <span class="text-[#5f7065]">─────</span>
        <span class="text-[#5f7065]">03 Simpan &amp; bagikan</span>
    </div>

    {{-- Tab Kategori --}}
    <div class="mt-6 flex flex-wrap gap-2.5">
        @foreach ($kategories as $kat)
            <a href="{{ route('desain.templat.index', ['kategori' => $kat->slug]) }}"
               class="inline-flex h-[44px] items-center justify-center rounded-[6px] px-5 text-[14px] font-semibold transition {{ $activeKategori?->id_kategori === $kat->id_kategori ? 'bg-[#164b39] text-white' : 'bg-[#e9efe6] text-[#193d30] hover:bg-[#dce6d8]' }}">
                {{ $kat->nama_kategori }}
            </a>
        @endforeach
    </div>

    <div class="mt-7">
        <h2 class="font-serif text-[22px] text-[#193d30]">
            Templat {{ strtolower($activeKategori?->nama_kategori ?? 'furnitur') }}
        </h2>
        <p class="mt-1 text-[13px] text-[#5f7065]">Tersedia untuk disesuaikan</p>
    </div>

    @if ($templat->isEmpty())
        <div class="mt-5 rounded-[12px] border border-[#dce4d8] bg-white p-8 text-center">
            <p class="font-serif text-[18px] text-[#193d30]">Templat belum tersedia pada kategori ini</p>
            <p class="mt-1 text-[13px] text-[#5f7065]">Silakan pilih kategori furnitur lainnya.</p>
        </div>
    @else
        <div class="mt-5 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($templat as $item)
                <a href="{{ route('desain.editor', $item->id_templat) }}"
                   class="group flex flex-col justify-between rounded-[12px] border border-[#dce4d8] bg-white p-4 transition hover:border-[#164b39]/40 hover:shadow-sm">
                    <div class="flex h-[158px] items-center justify-center overflow-hidden rounded-[10px] bg-[#eef1e8]">
                        <canvas
                            class="templat-thumb-canvas h-full w-full"
                            width="366"
                            height="158"
                            data-konfig='@json($item->konfigurasi_default)'
                        ></canvas>
                    </div>

                    <div class="mt-4">
                        <h3 class="font-serif text-[18px] text-[#193d30]">{{ $item->nama_templat }}</h3>
                        <p class="mt-1 text-[13px] text-[#5f7065]">{{ $item->deskripsi }}</p>
                        <p class="mt-4 text-[14px] font-semibold text-[#164b39] group-hover:underline">
                            Gunakan templat →
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.ArtoInventStudio) return;
        document.querySelectorAll('.templat-thumb-canvas').forEach((canvas) => {
            const raw = JSON.parse(canvas.dataset.konfig || '{}');
            const renderer = new window.ArtoInventStudio.PratinjauDesain(canvas, { showGrid: false });
            renderer.renderDesain({
                bentuk: raw.bentuk || 'meja_makan',
                ukuran: {
                    panjang: raw.ukuran?.panjang?.default ?? 160,
                    lebar: raw.ukuran?.lebar?.default ?? 80,
                    tinggi: raw.ukuran?.tinggi?.default ?? 75,
                },
                warna: raw.warna_default || 'natural',
                warna_tersedia: raw.warna_tersedia || [],
                komponen: (raw.komponen_tersedia || []).filter(k => k.default).map(k => k.id),
                komponen_tersedia: raw.komponen_tersedia || [],
            });
        });
    });
</script>
@endpush
