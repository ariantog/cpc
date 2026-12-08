<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class GatewayKey extends Model
{
    protected $fillable = [
        'key_id',
        'name',
        'secret',
        'allowed_reader_ids',
        'is_active',
        'last_used_at',
    ];

    protected function casts(): array
    {
        return [
            'allowed_reader_ids' => 'array',
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    public static function generateKeyId(): string
    {
        return 'gw_'.Str::lower(Str::random(12));
    }

    public static function generatePlainSecret(): string
    {
        return Str::random(48);
    }

    public function setPlainSecret(string $plain): void
    {
        $this->secret = Crypt::encryptString($plain);
    }

    public function plainSecret(): string
    {
        try {
            return Crypt::decryptString($this->secret);
        } catch (DecryptException) {
            return $this->secret;
        }
    }

    public function allowsReader(string $readerId): bool
    {
        $allowed = $this->allowed_reader_ids;

        if ($allowed === null || $allowed === []) {
            return true;
        }

        return in_array((string) $readerId, array_map('strval', $allowed), true);
    }
}