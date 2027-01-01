@extends('layouts.admin')

@section('title', 'Kelola Foto Produk — Admin ArtoInvent')

@section('content')
    <nav class="text-[12px] text-[#5f7065]">
        <a href="{{ route('admin.produk.index') }}" class="hover:text-[#164b39]">Produk</a>
        <span class="mx-2">/</span>
        <a href="{{ route('admin.produk.edit', $produk->id_produk) }}" class="hover:text-[#164b39]">{{ $produk->nama_produk }}</a>
        <span class="mx-2">/</span>
        <span class="text-[#193d30]">Foto produk</span>
    </nav>

    <h1 class="mt-3 font-serif text-[30px] text-[#193d30]">Kelola foto produk</h1>
    <p class="mt-1 text-[14px] text-[#5f7065]">
        Tambahkan atau ganti foto untuk produk <span class="font-semibold text-[#193d30]">{{ $produk->nama_produk }}</span>.
    </p>

    <form method="POST" action="{{ route('admin.produk.foto.update', $produk->id_produk) }}" enctype="multipart/form-data" class="mt-7 max-w-[540px] rounded-[10px] border border-[#d8e2d5] bg-white p-6">
        @csrf

        <p class="text-[12px] font-medium text-[#5f7065]">Foto saat ini</p>
        <div class="mt-2 overflow-hidden rounded-[8px] border border-[#d8e2d5] bg-[#f1f4ec]">
            <img
                id="preview-foto"
                src="{{ $produk->foto_url }}"
                alt="{{ $produk->nama_produk }}"
                class="h-[260px] w-full object-cover"
            >
        </div>

        <div class="mt-5">
            <label for="foto" class="block text-[13px] font-medium text-[#193d30]">
                Pilih berkas foto baru *
            </label>
            <input
                type="file"
                id="foto"
                name="foto"
                accept="image/jpeg,image/png,image/webp"
                required
                class="mt-2 block w-full rounded-[6px] border border-[#d8e2d5] bg-[#fafbf8] p-2.5 text-[13px] text-[#193d30]"
            >
            <p class="mt-1.5 text-[11px] text-[#5f7065]">Format yang didukung: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('admin.produk.index') }}"
               class="inline-flex h-[46px] flex-1 items-center justify-center rounded-[7px] bg-[#e9efe6] text-[14px] font-semibold text-[#193d30] transition hover:bg-[#dce6d8]">
                Kembali
            </a>
            <button
                type="submit"
                class="h-[46px] flex-[2] cursor-pointer rounded-[7px] bg-[#164b39] text-[14px] font-semibold text-white transition hover:bg-[#123f30]"
            >
                Unggah &amp; simpan foto
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('foto')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        document.getElementById('preview-foto').src = URL.createObjectURL(file);
    });
</script>
@endpush
