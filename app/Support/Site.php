<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Site
{
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("site-setting:{$key}", 300, fn () => SiteSetting::get($key, $default));
    }

    public static function image(?string $path, string $fallback = 'school'): string
    {
        if (filled($path) && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return route('placeholder.image', ['type' => $fallback]);
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) self::get('whatsapp', '6281234567890'));
        $text = $message ?: 'Halo, saya ingin bertanya tentang informasi sekolah.';

        return "https://wa.me/{$number}?text=" . rawurlencode($text);
    }

    public static function excerpt(?string $text, int $limit = 140): string
    {
        return Str::limit(trim(strip_tags((string) $text)), $limit);
    }
}
