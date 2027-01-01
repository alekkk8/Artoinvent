@extends('layouts.studio')

@section('title', 'Desain Tersimpan — ' . ($desain->nama_rancangan ?: $templat->nama_templat))
@section('studio-breadcrumb', 'Desain kustom / Rancangan tersimpan')

@section('content')
    @php
        $konfig = $desain->konfigurasi_desain ?? [];
        $ukuran = $konfig['ukuran'] ?? ['panjang' => 0, 'lebar' => 0, 'tinggi' => 0];
        $templatKonfig = $templat->konfigurasi_default ?? [];
        $warnaObj = collect($templatKonfig['warna_tersedia'] ?? [])->firstWhere('id', $konfig['warna'] ?? '');
        $warnaNama = $warnaObj['nama'] ?? ucfirst((string) ($konfig['warna'] ?? 'Natural'));
        $komponenSelected = $konfig['komponen'] ?? [];
        $komponenLabels = collect($templatKonfig['komponen_tersedia'] ?? [])
            ->whereIn('id', $komponenSelected)
            ->pluck('label')
            ->all();
        $shareUrl = route('desain.show', $desain->token_tautan);
        $pesanWa = "Halo Mebel Artojati Jaya Furniture, saya ingin berkonsultasi mengenai rancangan furnitur 2D \"{$desain->nama_rancangan}\" ({$templat->nama_templat}, {$ukuran['panjang']}x{$ukuran['lebar']}x{$ukuran['tinggi']} cm, warna {$warnaNama}). Tautan rancangan: {$shareUrl}";
    @endphp

    <div class="mb-6">
        <p class="text-[14px] font-semibold text-[#346044]">✓ Desain berhasil disimpan</p>
        <h1 class="mt-2 font-serif text-[30px] leading-[1.3] text-[#193d30] sm:text-[36px]">
            Siap dibagikan. Siap didiskusikan.
        </h1>
        <p class="mt-2 text-[15px] text-[#5f7065]">
            Simpan tautan ini untuk membuka kembali rancangan Anda, tanpa perlu akun.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Pratinjau 2D + Unduh PNG --}}
        <div class="lg:col-span-7">
            <div class="rounded-[12px] border border-[#d7e1d5] bg-[#edf1e8] p-5">
                <p class="mb-3 text-[11px] font-semibold tracking-wider text-[#5f7065] uppercase">
                    {{ strtoupper($desain->nama_rancangan ?: $templat->nama_templat) }}
                </p>
                <canvas id="canvas-desain-tersimpan" width="720" height="400" class="h-auto w-full rounded-[8px]"></canvas>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-5">
                <button
                    type="button"
                    id="btn-unduh-png"
                    class="inline-flex h-[46px] cursor-pointer items-center justify-center rounded-[7px] bg-[#164b39] px-7 text-[14px] font-semibold text-white transition hover:bg-[#123f30]"
                >
                    Unduh gambar PNG ↓
                </button>
                <a href="{{ route('desain.templat.index') }}" class="text-[14px] font-semibold text-[#164b39] hover:underline">
                    Buat desain lain →
                </a>
            </div>

            <div class="mt-6 space-y-2 text-[12px] text-[#5f7065]">
                <p>Gambar tidak otomatis terkirim ke WhatsApp. Unduh PNG dan lampirkan secara manual jika diperlukan.</p>
                <p>Tautan hanya membuka rancangan dan tidak memberikan akses administrasi.</p>
                <p>Kelayakan produksi, material, dan harga tetap perlu dikonfirmasi kepada toko.</p>
            </div>
        </div>

        {{-- Ringkasan dan Bagikan --}}
        <aside class="lg:col-span-5">
            <div class="rounded-[12px] border border-[#d7e1d5] bg-white p-6">
                <h2 class="font-serif text-[24px] text-[#193d30]">
                    {{ $desain->nama_rancangan ?: $templat->nama_templat }}
                </h2>
                <p class="mt-1 text-[13px] text-[#5f7065]">Templat {{ strtolower($templat->nama_templat) }}</p>

                <dl class="mt-6 space-y-3 border-t border-[#e9efe6] pt-5 text-[12px]">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#5f7065]">Panjang / lebar / tinggi</dt>
                        <dd class="font-medium text-[#193d30]">
                            {{ $ukuran['panjang'] }} / {{ $ukuran['lebar'] }} / {{ $ukuran['tinggi'] }} cm
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#5f7065]">Warna</dt>
                        <dd class="font-medium text-[#193d30]">{{ $warnaNama }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#5f7065]">Komponen</dt>
                        <dd class="text-right font-medium text-[#193d30]">
                            {{ count($komponenLabels) ? implode(', ', $komponenLabels) : 'Standar' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-[#e9efe6] pt-5">
                    <p class="text-[13px] font-semibold text-[#193d30]">Tautan rancangan</p>
                    <div class="mt-2 rounded-[10px] border border-[#d7e1d5] bg-[#f3f5ef] p-3 text-[12px] break-all text-[#5f7065]" id="teks-tautan-desain">
                        {{ $shareUrl }}
                    </div>

                    <button
                        type="button"
                        id="btn-salin-tautan"
                        class="mt-3 h-[46px] w-full cursor-pointer rounded-[7px] bg-[#e9efe6] text-[14px] font-semibold text-[#193d30] transition hover:bg-[#dce6d8]"
                    >
                        Salin tautan
                    </button>

                    <x-whatsapp-link
                        :pesan="$pesanWa"
                        label="Bagikan ke WhatsApp ↗"
                        class="mt-3 h-[46px] w-full rounded-[7px]"
                    />
                </div>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('canvas-desain-tersimpan');
        if (window.ArtoInventStudio && canvas) {
            const renderer = new window.ArtoInventStudio.PratinjauDesain(canvas, { showGrid: false });
            const konfig = @json($konfig);
            const templatKonfig = @json($templatKonfig);

            renderer.renderDesain({
                bentuk: konfig.bentuk || templatKonfig.bentuk || 'meja_makan',
                ukuran: konfig.ukuran || { panjang: 160, lebar: 80, tinggi: 75 },
                warna: konfig.warna || 'natural',
                warna_tersedia: templatKonfig.warna_tersedia || [],
                komponen: konfig.komponen || [],
                komponen_tersedia: templatKonfig.komponen_tersedia || [],
            });

            const downloader = new window.ArtoInventStudio.UnduhGambarDesain(canvas);
            document.getElementById('btn-unduh-png')?.addEventListener('click', function () {
                downloader.download('desain-{{ $desain->token_tautan }}.png');
            });
        }

        document.getElementById('btn-salin-tautan')?.addEventListener('click', async function () {
            const url = document.getElementById('teks-tautan-desain')?.textContent?.trim() || window.location.href;
            try {
                await navigator.clipboard.writeText(url);
                this.textContent = '✓ Tautan tersalin';
                setTimeout(() => { this.textContent = 'Salin tautan'; }, 2000);
            } catch {
                window.prompt('Salin tautan berikut:', url);
            }
        });
    });
</script>
@endpush
