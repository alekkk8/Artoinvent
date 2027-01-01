@props(['stok' => 0])

@php
    $tersedia = (int) $stok > 0;
@endphp

@if ($tersedia)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-[6px] bg-[#e5efe5] px-2.5 py-1 text-[11px] font-medium text-[#346044]']) }}>
        ● Tersedia
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-[6px] bg-[#f5ebe4] px-2.5 py-1 text-[11px] font-medium text-[#815d3d]']) }}>
        Tidak Tersedia
    </span>
@endif
