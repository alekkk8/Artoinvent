@extends('layouts.admin')

@section('title', 'Dashboard & Produk — Admin ArtoInvent')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-serif text-[30px] text-[#193d30]">Produk</h1>
            <p class="mt-1 text-[14px] text-[#5f7065]">
                Kelola informasi yang tampil pada katalog pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.produk.create') }}"
           class="inline-flex h-[46px] shrink-0 items-center justify-center rounded-[7px] bg-[#164b39] px-6 text-[14px] font-semibold text-white transition hover:bg-[#123f30]">
            + Tambah produk
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="rounded-[10px] border border-[#d8e2d5] bg-[#164b39] p-5 text-[#faf8ee]">
            <p class="text-[12px]">Total produk</p>
            <p class="mt-2 text-[32px] font-semibold">{{ $totalProduk }}</p>
        </div>

        <div class="rounded-[10px] border border-[#d8e2d5] bg-[#e9efe6] p-5">
            <p class="text-[12px] text-[#5f7065]">Tersedia</p>
            <p class="mt-2 text-[32px] font-semibold text-[#193d30]">{{ $totalTersedia }}</p>
        </div>

        <div class="rounded-[10px] border border-[#d8e2d5] bg-white p-5">
            <p class="text-[12px] text-[#5f7065]">Tidak Tersedia</p>
            <p class="mt-2 text-[32px] font-semibold text-[#193d30]">{{ $totalTidakTersedia }}</p>
        </div>
    </div>

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('admin.produk.index') }}" class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama produk…"
                class="h-[44px] w-full max-w-[420px] rounded-[6px] border border-[#d8e2d5] bg-white px-4 text-[13px] text-[#193d30] placeholder-[#5f7065] focus:border-[#164b39] focus:outline-none"
            >
            <select
                name="kategori"
                onchange="this.form.submit()"
                class="h-[44px] rounded-[7px] border border-[#d8e2d5] bg-[#e9efe6] px-4 text-[13px] font-semibold text-[#193d30] focus:border-[#164b39] focus:outline-none"
            >
                <option value="">Semua kategori</option>
                @foreach ($kategori as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ (string) $selectedKategori === (string) $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="h-[44px] cursor-pointer rounded-[7px] bg-[#164b39] px-5 text-[13px] font-semibold text-white sm:hidden">
                Cari
            </button>
        </div>

        <p class="text-[12px] text-[#5f7065]">
            {{ $produk->count() }} produk ditampilkan
        </p>
    </form>

    {{-- Table --}}
    <div class="mt-5 overflow-hidden rounded-[10px] border border-[#d8e2d5] bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e5ebe1] text-left">
                <thead class="bg-[#e9efe6] text-[11px] font-semibold text-[#5f7065]">
                    <tr>
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Harga</th>
                        <th class="px-4 py-3.5">Stok</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2ec] text-[13px]">
                    @forelse ($produk as $item)
                        <tr class="hover:bg-[#fafbf7]">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img
                                        src="{{ $item->foto_url }}"
                                        alt="{{ $item->nama_produk }}"
                                        class="h-[40px] w-[42px] shrink-0 rounded-[4px] object-cover"
                                    >
                                    <span class="font-medium text-[#193d30]">{{ $item->nama_produk }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-[#5f7065]">{{ $item->kategori?->nama_kategori }}</td>
                            <td class="px-4 py-3 font-medium text-[#193d30]">{{ $item->formatted_harga }}</td>
                            <td class="px-4 py-3 font-semibold text-[#193d30]">{{ $item->stok }} unit</td>
                            <td class="px-4 py-3">
                                <x-status-ketersediaan :stok="$item->stok" />
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.produk.edit', $item->id_produk) }}"
                                       class="font-semibold text-[#164b39] hover:underline">
                                        Ubah
                                    </a>
                                    <a href="{{ route('admin.produk.foto.edit', $item->id_produk) }}"
                                       class="font-medium text-[#5f7065] hover:text-[#193d30] hover:underline">
                                        Foto
                                    </a>
                                    <button
                                        type="button"
                                        data-delete-id="{{ $item->id_produk }}"
                                        data-delete-name="{{ $item->nama_produk }}"
                                        class="btn-open-delete cursor-pointer font-semibold text-[#a3473d] hover:underline"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-[#5f7065]">
                                Belum ada produk yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus (Figma Frame 11) --}}
    <div id="modal-konfirmasi-hapus" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="w-full max-w-[560px] rounded-[16px] border border-[#d8e2d5] bg-[#fafbf6] p-7 shadow-xl">
            <p class="text-[11px] font-semibold tracking-wider text-[#9b493e] uppercase">
                KONFIRMASI PENGHAPUSAN
            </p>
            <h2 class="mt-3 font-serif text-[28px] text-[#193d30]">
                Hapus produk ini?
            </h2>
            <p class="mt-3 text-[15px] leading-relaxed text-[#65716a]">
                <span id="delete-product-name" class="font-semibold text-[#193d30]"></span>
                akan dihapus dari inventaris dan tidak lagi ditampilkan pada katalog pelanggan.
            </p>
            <p class="mt-4 text-[12px] text-[#9b493e]">
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <form id="form-hapus-produk" method="POST" action="" class="mt-7 flex flex-col gap-3 sm:flex-row">
                @csrf
                @method('DELETE')
                <button
                    type="button"
                    id="btn-batal-hapus"
                    class="h-[46px] flex-1 cursor-pointer rounded-[6px] bg-[#e9efe6] text-[14px] font-semibold text-[#243e35] transition hover:bg-[#dce6d8]"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="h-[46px] flex-[2] cursor-pointer rounded-[6px] bg-[#a3473d] text-[14px] font-semibold text-white transition hover:bg-[#8d3b32]"
                >
                    Ya, hapus produk
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modal-konfirmasi-hapus');
        const nameSpan = document.getElementById('delete-product-name');
        const form = document.getElementById('form-hapus-produk');
        const cancelBtn = document.getElementById('btn-batal-hapus');

        document.querySelectorAll('.btn-open-delete').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.deleteId;
                const name = btn.dataset.deleteName;
                nameSpan.textContent = name;
                form.action = `{{ url('/admin/produk') }}/${id}`;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        cancelBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    });
</script>
@endpush
