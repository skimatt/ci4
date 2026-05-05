<?php

if (!function_exists('encode_id')) {
    /**
     * Mengubah ID numerik menjadi string terenkripsi yang panjang.
     */
    function encode_id(int $id): string
    {
        // Panggil service encrypter yang benar
        $encrypter = \Config\Services::encrypter();
        
        $encrypted = $encrypter->encrypt((string)$id);
        
        // Ubah ke format hex agar aman dan tidak memuat karakter spesial untuk URL
        return bin2hex($encrypted);
    }
}

if (!function_exists('decode_id')) {
    /**
     * Mengubah kembali string terenkripsi menjadi ID numerik.
     */
    function decode_id(string $hash): ?int
    {
        // Panggil service encrypter yang benar
        $encrypter = \Config\Services::encrypter();
        
        $binary = hex2bin($hash);

        if ($binary === false) {
            return null;
        }

        try {
            $decrypted = $encrypter->decrypt($binary);
            return (int)$decrypted;
        } catch (\Exception $e) {
            return null;
        }
    }
}