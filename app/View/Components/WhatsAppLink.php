<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class WhatsAppLink extends Component
{
    public string $nomorToko;

    public string $pesanAwal;

    public string $url;

    public string $label;

    public string $variant;

    public function __construct(
        ?string $pesan = null,
        string $label = 'Hubungi toko ↗',
        string $variant = 'primary'
    ) {
        $this->nomorToko = $this->normalizeNumber((string) config('artoinvent.toko.whatsapp_number', '6281329743621'));
        $this->pesanAwal = $pesan ?: 'Halo Mebel Artojati Jaya Furniture, saya ingin berkonsultasi mengenai produk furnitur.';
        $this->label = $label;
        $this->variant = $variant;
        $this->url = $this->buildUrl($this->pesanAwal);
    }

    public function buildPesan(?string $custom = null): string
    {
        return $custom ?: $this->pesanAwal;
    }

    public function buildUrl(string $pesan): string
    {
        return 'https://wa.me/'.$this->nomorToko.'?text='.rawurlencode($pesan);
    }

    protected function normalizeNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?: '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    public function render(): View
    {
        return view('components.whatsapp-link');
    }
}
