<?php

declare(strict_types=1);

namespace pocketmine\utils;

use Random\RandomException;

final class Crypto
{
    private public const CIPHER = 'AES-256-CBC';

    /** @throws RandomException */
    public static function aesEncode(string $str, string $key): string
    {
        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        $iv = random_bytes($ivLength);
        $encrypted = openssl_encrypt($str, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $encrypted);
    }

    public static function aesDecode(string $str, string $key): string
    {
        $data = base64_decode($str);
        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        $iv = substr($data, 0, $ivLength);
        $encrypted = substr($data, $ivLength);
        return openssl_decrypt($encrypted, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
    }
}