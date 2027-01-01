@extends('layouts.admin')

@section('title', 'Tambah Produk Baru — Admin ArtoInvent')

@section('content')
    <nav class="text-[12px] text-[#5f7065]">
        <a href="{{ route('admin.produk.index') }}" class="hover:text-[#164b39]">Produk</a>
        <span class="mx-2">/</span>
        <span class="text-[#193d30]">Tambah produk</span>
    </nav>

    <h1 class="mt-3 font-serif text-[30px] text-[#193d30]">Tambah produk baru</h1>
    <p class="mt-1 text-[14px] text-[#5f7065]">
        Informasi yang disimpan akan ditampilkan di katalog pelanggan.
    </p>

    <form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data" class="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-12">
        @csrf

        {{-- Informasi Produk --}}
        <section class="rounded-[10px] border border-[#d8e2d5] bg-white p-6 lg:col-span-7">
            <h2 class="font-serif text-[19px] text-[#193d30]">Informasi produk</h2>

            <div class="mt-5 space-y-5">
                <div>
                    <label for="nama_produk" class="block text-[13px] font-medium text-[#193d30]">
                        Nama produk *
                    </label>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        value="{{ old('nama_produk') }}"
                        maxlength="100"
                        required
                        placeholder="Masukkan nama produk"
                        class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                    <p class="mt-1 text-[11px] text-[#5f7065]">Maksimal 100 karakter.</p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="id_kategori" class="block text-[13px] font-medium text-[#193d30]">
                            Kategori *
                        </label>
                        <select
                            id="id_kategori"
                            name="id_kategori"
                            required
                            class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                        >
                            <option value="">Pilih kategori</option>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ (string) old('id_kategori') === (string) $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[11px] text-[#5f7065]">Pilih dari enam kategori tersedia.</p>
                    </div>

                    <div>
                        <label for="harga" class="block text-[13px] font-medium text-[#193d30]">
                            Harga (Rp) *
                        </label>
                        <input
                            type="number"
                            id="harga"
                            name="harga"
                            value="{{ old('harga', 0) }}"
                            min="0"
                            step="0.01"
                            required
                            placeholder="0.00"
                            class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                        >
                        <p class="mt-1 text-[11px] text-[#5f7065]">Angka ≥ 0, dua angka desimal.</p>
                    </div>
                </div>

                <div>
                    <label for="stok" class="block text-[13px] font-medium text-[#193d30]">
                        Jumlah stok awal *
                    </label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', 0) }}"
                        min="0"
                        step="1"
                        required
                        class="mt-2 h-[46px] w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] px-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >
                    <p class="mt-1 text-[11px] text-[#5f7065]">Bilangan bulat ≥ 0. Status katalog mengikuti jumlah stok.</p>
                </div>

                <div>
                    <label for="deskripsi" class="block text-[13px] font-medium text-[#193d30]">
                        Deskripsi (opsional)
                    </label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                        placeholder="Ceritakan informasi furnitur…"
                        class="mt-2 w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] p-3.5 text-[14px] text-[#193d30] focus:border-[#164b39] focus:outline-none"
                    >{{ old('deskripsi') }}</textarea>
                </div>
            </div>
        </section>

        {{-- Foto Produk & Aksi --}}
        <section class="flex flex-col gap-6 lg:col-span-5">
            <div class="rounded-[10px] border border-[#d8e2d5] bg-white p-6">
                <h2 class="font-serif text-[19px] text-[#193d30]">Foto produk</h2>

                <div class="mt-5 flex h-[186px] flex-col items-center justify-center rounded-[6px] border border-dashed border-[#b1c5b1] bg-[#f1f4ec] p-4 text-center">
                    <img id="preview-foto" src="" alt="" class="hidden max-h-[160px] rounded-[4px] object-contain">
                    <div id="placeholder-foto">
                        <p class="text-[14px] font-medium text-[#193d30]">Tambahkan foto produk</p>
                        <p class="mt-1 text-[12px] text-[#5f7065]">Pilih gambar dari perangkat Anda (JPG, PNG, WEBP maks. 2 MB).</p>
                    </div>
                </div>

                <label class="mt-4 flex h-[46px] w-full cursor-pointer items-center justify-center rounded-[7px] bg-[#e9efe6] text-[14px] font-semibold text-[#193d30] transition hover:bg-[#dce6d8]">
                    Pilih foto
                    <input type="file" name="foto" id="input-foto" accept="image/jpeg,image/png,image/webp" class="hidden">
                </label>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('admin.produk.index') }}"
                   class="inline-flex h-[46px] flex-1 items-center justify-center rounded-[7px] bg-[#e9efe6] text-[14px] font-semibold text-[#193d30] transition hover:bg-[#dce6d8]">
                    Batal
                </a>
                <button
                    type="submit"
                    class="h-[46px] flex-[2] cursor-pointer rounded-[7px] bg-[#164b39] text-[14px] font-semibold text-white transition hover:bg-[#123f30]"
                >
                    Simpan produk
                </button>
            </div>
        </section>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('input-foto')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const preview = document.getElementById('preview-foto');
        const placeholder = document.getElementById('placeholder-foto');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    });
</script>
@endpush
