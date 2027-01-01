<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemplatDesain extends Model
{
    protected $table = 'templat_desain';

    protected $primaryKey = 'id_templat';

    protected $fillable = [
        'id_kategori',
        'nama_templat',
        'deskripsi',
        'thumbnail_path',
        'konfigurasi_default',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'konfigurasi_default' => 'array',
            'status_aktif' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function desainKustom(): HasMany
    {
        return $this->hasMany(DesainKustom::class, 'id_templat', 'id_templat');
    }

    public function getKonfigurasi(): array
    {
        return $this->konfigurasi_default ?? [];
    }
}
