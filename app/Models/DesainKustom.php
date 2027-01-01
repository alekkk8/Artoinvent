<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DesainKustom extends Model
{
    protected $table = 'desain_kustom';

    protected $primaryKey = 'id_desain';

    protected $fillable = [
        'id_templat',
        'token_tautan',
        'nama_rancangan',
        'konfigurasi_desain',
    ];

    protected function casts(): array
    {
        return [
            'konfigurasi_desain' => 'array',
        ];
    }

    public function templat(): BelongsTo
    {
        return $this->belongsTo(TemplatDesain::class, 'id_templat', 'id_templat');
    }

    public static function generateToken(): string
    {
        do {
            $token = (string) Str::uuid();
        } while (static::where('token_tautan', $token)->exists());

        return $token;
    }
}
