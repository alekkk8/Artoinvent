<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
    ];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_kategori', 'id_kategori');
    }

    public function templatDesain(): HasMany
    {
        return $this->hasMany(TemplatDesain::class, 'id_kategori', 'id_kategori');
    }

    public static function getAllKategori(): Collection
    {
        return static::orderBy('id_kategori')->get();
    }
}
