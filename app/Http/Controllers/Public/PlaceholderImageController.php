<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class PlaceholderImageController extends Controller
{
    public function __invoke(string $type = 'school'): Response
    {
        $labels = [
            'school' => 'SMA',
            'post' => 'Berita',
            'teacher' => 'Guru',
            'achievement' => 'Prestasi',
            'activity' => 'Kegiatan',
            'facility' => 'Fasilitas',
            'gallery' => 'Galeri',
        ];

        $label = $labels[$type] ?? 'SMA';

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 720" role="img" aria-label="{$label}">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#0f766e"/>
      <stop offset="0.52" stop-color="#2563eb"/>
      <stop offset="1" stop-color="#f59e0b"/>
    </linearGradient>
    <pattern id="grid" width="72" height="72" patternUnits="userSpaceOnUse">
      <path d="M72 0H0v72" fill="none" stroke="#ffffff" stroke-opacity=".13" stroke-width="2"/>
    </pattern>
  </defs>
  <rect width="1200" height="720" rx="28" fill="url(#bg)"/>
  <rect width="1200" height="720" fill="url(#grid)"/>
  <circle cx="995" cy="130" r="150" fill="#ffffff" opacity=".14"/>
  <circle cx="180" cy="625" r="210" fill="#ffffff" opacity=".12"/>
  <path d="M190 454h820v84H190zM282 340h636v92H282zM344 250h512v68H344z" fill="#fff" opacity=".86"/>
  <path d="M252 454V318l348-166 348 166v136" fill="none" stroke="#fff" stroke-width="34" stroke-linejoin="round" opacity=".9"/>
  <text x="600" y="620" text-anchor="middle" font-family="Inter, Arial, sans-serif" font-size="76" font-weight="800" fill="#ffffff">{$label}</text>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
