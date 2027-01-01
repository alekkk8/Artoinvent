@props(['class' => ''])

@php
    $baseClass = match ($variant) {
        'secondary' => 'inline-flex items-center justify-center rounded-[6px] bg-[#e9efe6] px-5 py-2.5 text-[14px] font-semibold text-[#193d30] transition hover:bg-[#dce6d8]',
        'outline' => 'inline-flex items-center justify-center rounded-[6px] border border-[#d7e1d5] bg-white px-5 py-2.5 text-[14px] font-semibold text-[#164b39] transition hover:bg-[#f3f6f0]',
        default => 'inline-flex items-center justify-center rounded-[6px] bg-[#164b39] px-5 py-2.5 text-[14px] font-semibold text-white transition hover:bg-[#123f30]',
    };
@endphp

<a
    href="{{ $url }}"
    target="_blank"
    rel="noopener noreferrer"
    {{ $attributes->merge(['class' => $baseClass . ' ' . $class]) }}
>
    {{ $slot->isNotEmpty() ? $slot : $label }}
</a>
