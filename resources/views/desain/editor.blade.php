@extends('layouts.studio')

@section('title', 'Editor Desain 2D — ' . $templat->nama_templat)
@section('studio-breadcrumb', 'Studio desain 2D / ' . $templat->nama_templat)

@section('content')
    <form id="form-simpan-desain" method="POST" action="{{ route('desain.simpan') }}">
        @csrf
        <input type="hidden" name="id_templat" value="{{ $templat->id_templat }}">
        <input type="hidden" name="konfigurasi_desain" id="input-konfigurasi-desain" value="">

        {{-- Top Action Bar --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('desain.templat.index', ['kategori' => $templat->kategori?->slug]) }}"
                   class="inline-flex h-[44px] items-center justify-center rounded-[7px] bg-[#e9efe6] px-5 text-[14px] font-semibold text-[#193d30] transition hover:bg-[#dce6d8]">
                    ← Ganti templat
                </a>
                <p class="hidden text-[13px] font-medium text-[#164b39] lg:block">
                    01 Pilih templat &nbsp;/&nbsp; 02 Sesuaikan &nbsp;/&nbsp; <span class="text-[#5f7065]">03 Simpan &amp; bagikan</span>
                </p>
            </div>

            <button
                type="submit"
                class="inline-flex h-[46px] cursor-pointer items-center justify-center rounded-[6px] bg-[#164b39] px-7 text-[14px] font-semibold text-white transition hover:bg-[#123f30]"
            >
                Simpan desain →
            </button>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-[8px] border border-[#e3c0bc] bg-[#fdf2f1] px-4 py-3 text-[13px] text-[#9b493e]">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Main Editor Grid --}}
        <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Panel Penyesuaian --}}
            <aside class="rounded-[12px] border border-[#d7e1d5] bg-white p-5 lg:col-span-4 xl:col-span-3">
                <h1 class="font-serif text-[19px] text-[#193d30]">Sesuaikan furnitur</h1>
                <p class="mt-1 text-[12px] text-[#5f7065]">Templat: {{ $templat->nama_templat }}</p>

                <div id="editor-error-box" class="mt-4 hidden rounded-[6px] border border-[#e3c0bc] bg-[#fdf2f1] px-3 py-2 text-[12px] text-[#9b493e]"></div>

                <div class="mt-5">
                    <label for="nama_rancangan" class="block text-[12px] font-medium text-[#193d30]">
                        Nama rancangan (opsional)
                    </label>
                    <input
                        type="text"
                        id="nama_rancangan"
                        name="nama_rancangan"
                        maxlength="100"
                        value="{{ old('nama_rancangan', $templat->nama_templat . ' kustom') }}"
                        placeholder="Contoh: Meja ruang makan"
                        class="mt-1.5 h-[44px] w-full rounded-[6px] border border-[#d7e1d5] bg-[#fafbf7] px-3 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                </div>

                @php
                    $ukuran = $konfigurasi['ukuran'] ?? [];
                    $p = $ukuran['panjang'] ?? ['min' => 80, 'max' => 240, 'default' => 160];
                    $l = $ukuran['lebar'] ?? ['min' => 45, 'max' => 120, 'default' => 80];
                    $t = $ukuran['tinggi'] ?? ['min' => 40, 'max' => 220, 'default' => 75];
                    $warnaList = $konfigurasi['warna_tersedia'] ?? [];
                    $warnaDefault = $konfigurasi['warna_default'] ?? ($warnaList[0]['id'] ?? 'natural');
                    $warnaAktifObj = collect($warnaList)->firstWhere('id', $warnaDefault);
                    $komponenList = $konfigurasi['komponen_tersedia'] ?? [];
                @endphp

                <div class="mt-6">
                    <h2 class="text-[14px] font-semibold text-[#193d30]">Ukuran furnitur (cm)</h2>
                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <div>
                            <label for="input-panjang" class="block text-[12px] font-medium text-[#193d30]">
                                Panjang ({{ $p['min'] }}–{{ $p['max'] }})
                            </label>
                            <input
                                type="number"
                                id="input-panjang"
                                min="{{ $p['min'] }}"
                                max="{{ $p['max'] }}"
                                value="{{ $p['default'] }}"
                                class="mt-1 h-[44px] w-full rounded-[6px] border border-[#d7e1d5] bg-[#fafbf7] px-3 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                            >
                        </div>
                        <div>
                            <label for="input-lebar" class="block text-[12px] font-medium text-[#193d30]">
                                Lebar ({{ $l['min'] }}–{{ $l['max'] }})
                            </label>
                            <input
                                type="number"
                                id="input-lebar"
                                min="{{ $l['min'] }}"
                                max="{{ $l['max'] }}"
                                value="{{ $l['default'] }}"
                                class="mt-1 h-[44px] w-full rounded-[6px] border border-[#d7e1d5] bg-[#fafbf7] px-3 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="mt-3">
                        <label for="input-tinggi" class="block text-[12px] font-medium text-[#193d30]">
                            Tinggi ({{ $t['min'] }}–{{ $t['max'] }} cm)
                        </label>
                        <input
                            type="number"
                            id="input-tinggi"
                            min="{{ $t['min'] }}"
                            max="{{ $t['max'] }}"
                            value="{{ $t['default'] }}"
                            class="mt-1 h-[44px] w-full rounded-[6px] border border-[#d7e1d5] bg-[#fafbf7] px-3 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                        >
                    </div>
                    <p class="mt-2 text-[11px] text-[#5f7065]">Rentang mengikuti templat yang dipilih.</p>
                </div>

                <div class="mt-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[14px] font-semibold text-[#193d30]">Warna</h2>
                        <span id="label-warna-aktif" class="text-[12px] text-[#5f7065]">
                            {{ $warnaAktifObj['nama'] ?? 'Natural' }}
                        </span>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        @foreach ($warnaList as $warna)
                            <button
                                type="button"
                                data-color-id="{{ $warna['id'] }}"
                                data-color-name="{{ $warna['nama'] }}"
                                title="{{ $warna['nama'] }}"
                                style="background-color: {{ $warna['hex'] }};"
                                class="h-[34px] w-[38px] cursor-pointer rounded-[5px] border border-black/15 transition {{ $warna['id'] === $warnaDefault ? 'ring-2 ring-[#123f30] ring-offset-2' : '' }}"
                            ></button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6">
                    <h2 class="text-[14px] font-semibold text-[#193d30]">Komponen</h2>
                    <div class="mt-2.5 flex flex-wrap gap-x-5 gap-y-2">
                        @foreach ($komponenList as $komp)
                            <label class="inline-flex cursor-pointer items-center gap-2 text-[13px] text-[#193d30]">
                                <input
                                    type="checkbox"
                                    data-komponen-id="{{ $komp['id'] }}"
                                    {{ !empty($komp['default']) ? 'checked' : '' }}
                                    class="h-4 w-4 rounded border-[#ccd9cc] text-[#164b39] focus:ring-[#164b39]"
                                >
                                <span>{{ $komp['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button
                    type="button"
                    id="btn-terapkan-perubahan"
                    class="mt-6 h-[38px] w-full cursor-pointer rounded-[5px] bg-[#164b39] text-[12px] font-semibold text-white transition hover:bg-[#123f30]"
                >
                    Terapkan perubahan
                </button>
            </aside>

            {{-- Area Pratinjau 2D --}}
            <div class="lg:col-span-8 xl:col-span-9">
                @include('desain.partials.pratinjau', [
                    'judul' => 'PRATINJAU 2D',
                    'sudut' => 'Tampak depan',
                    'canvasId' => 'canvas-pratinjau-2d',
                    'wrapperClass' => 'h-full min-h-[420px] lg:min-h-[600px]',
                ])
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.ArtoInventStudio) return;
        const canvas = document.getElementById('canvas-pratinjau-2d');
        const form = document.getElementById('form-simpan-desain');
        const errorBox = document.getElementById('editor-error-box');
        const templateConfig = @json($konfigurasi);

        new window.ArtoInventStudio.EditorDesain({
            canvas,
            templateConfig,
            form,
            errorBox,
        });
    });
</script>
@endpush
