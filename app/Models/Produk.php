<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_admin',
        'id_kategori',
        'nama_produk',
        'harga',
        'deskripsi',
        'stok',
        'foto_path',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function getStatusKetersediaan(): string
    {
        return $this->stok > 0 ? 'Tersedia' : 'Tidak Tersedia';
    }

    public function isTersedia(): bool
    {
        return $this->stok > 0;
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp'.number_format((float) $this->harga, 0, ',', '.');
    }

    public function getFotoUrlAttribute(): string
    {
        if (! $this->foto_path) {
            return asset('images/produk/meja-sena.png');
        }

        if (str_starts_with($this->foto_path, 'images/')) {
            return asset($this->foto_path);
        }

        return asset('storage/'.$this->foto_path);
    }

    public function updateStok(int $jumlah): bool
    {
        $this->stok = max(0, $jumlah);

        return $this->save();
    }

    public function updateFotoPath(?string $path): bool
    {
        $this->foto_path = $path;

        return $this->save();
    }
}
