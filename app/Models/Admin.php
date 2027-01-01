<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Admin extends Authenticatable
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_admin', 'id_admin');
    }

    public static function findByUsername(string $username): ?self
    {
        return static::where('username', strtolower(trim($username)))->first();
    }

    public function verifyCredentials(string $password): bool
    {
        return Hash::check($password, $this->password);
    }
}
