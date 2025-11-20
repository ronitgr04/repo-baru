<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class SocialAccountExists implements ValidationRule
{
    public function __construct(private string $platform) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value) return; // kosong = lolos (nullable)

        [$url, $headers] = match ($this->platform) {
            'instagram' => ["https://www.instagram.com/{$value}/", ['User-Agent' => 'Mozilla/5.0']],
            'linkedin'  => ["https://www.linkedin.com/in/{$value}/", ['User-Agent' => 'Mozilla/5.0']],
            'github'    => ["https://github.com/{$value}",          ['User-Agent' => 'Mozilla/5.0']],
            default     => [null, []],
        };

        try {
            // 200–399 kita anggap ada. LinkedIn kadang balas 999 untuk bot—anggap valid.
            $resp = Http::withHeaders($headers)->timeout(5)->get($url);

            $status = $resp->status();
            if (!($status >= 200 && $status < 400) && !($this->platform === 'linkedin' && $status == 999)) {
                $fail('akun tersebut tidak ditemukan.');
            }
        } catch (\Throwable $e) {
            // Timeout/dsb → perlakukan sebagai tidak ditemukan
            $fail('akun tersebut tidak ditemukan.');
        }
    }
}
