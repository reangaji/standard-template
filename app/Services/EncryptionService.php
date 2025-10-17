<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EncryptionService
{
    public static function encrypt(?string $plainText): ?string
    {
        if ($plainText === null || $plainText === '') return null;

        $mode = config('services.encryption.mode', 'local');
        try {
            if ($mode === 'remote') {
                $res = Http::withToken(config('services.encryption.token'))
                    ->post(rtrim(config('services.encryption.endpoint'),'/').'/encrypt', ['data' => $plainText]);
                if ($res->successful()) return $res->json('cipher');
                Log::error('Remote encryption failed', ['body'=>$res->body()]);
            }
            return Crypt::encryptString($plainText);
        } catch (\Throwable $e) {
            Log::error('Encryption failed: '.$e->getMessage());
            return null;
        }
    }

    public static function decrypt(?string $cipherText): ?string
    {
        if ($cipherText === null || $cipherText === '') return null;

        $mode = config('services.encryption.mode', 'local');
        try {
            if ($mode === 'remote') {
                $res = Http::withToken(config('services.encryption.token'))
                    ->post(rtrim(config('services.encryption.endpoint'),'/').'/decrypt', ['cipher' => $cipherText]);
                if ($res->successful()) return $res->json('data');
                Log::error('Remote decryption failed', ['body'=>$res->body()]);
            }
            return Crypt::decryptString($cipherText);
        } catch (\Throwable $e) {
            Log::warning('Decryption failed (masked): '.$e->getMessage());
            return null;
        }
    }

    public static function mask(?string $value, int $visible = 3): ?string
    {
        if ($value === null) return null;
        $len = strlen($value);
        return $len <= $visible ? str_repeat('*', $len) : substr($value, 0, $visible).str_repeat('*', $len - $visible);
    }
}
