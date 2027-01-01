@php
    $judul = $judul ?? 'PRATINJAU 2D';
    $sudut = $sudut ?? 'Tampak depan';
    $canvasId = $canvasId ?? 'canvas-pratinjau-2d';
    $wrapperClass = $wrapperClass ?? '';
@endphp

<div class="flex flex-col overflow-hidden rounded-[12px] border border-[#d7e1d5] bg-[#edf1e9] p-4 sm:p-6 {{ $wrapperClass }}">
    <div class="mb-3 flex items-center justify-between text-[11px] font-semibold tracking-wider text-[#5f7065] uppercase">
        <span>{{ $judul }}</span>
        <span class="font-normal normal-case text-[12px]">{{ $sudut }}</span>
    </div>

    <div class="flex flex-1 items-center justify-center">
        <canvas
            id="{{ $canvasId }}"
            width="920"
            height="480"
            class="h-auto w-full max-w-full rounded-[8px]"
        ></canvas>
    </div>
</div>
