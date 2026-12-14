<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

/**
 * robots.txt dan sitemap.xml dinamis.
 *
 * Hanya production yang boleh diindeks mesin pencari. Di staging/lokal, halaman diberi header
 * `X-Robots-Tag: noindex` (lihat SecurityHeaders) dan robots.txt TIDAK memblokir perayapan,
 * supaya Google bisa membaca `noindex` lalu menghapus URL staging yang sudah terlanjur terindeks.
 */
class SeoController extends Controller
{
    public function robots(): Response
    {
        $lines = ['User-agent: *'];

        if (app()->isProduction()) {
            foreach (['/admin', '/payment', '/booking', '/profil', '/pesanan', '/chatbot', '/auth', '/login', '/register', '/lupa-password', '/reset-password'] as $path) {
                $lines[] = 'Disallow: '.$path;
            }
            $lines[] = 'Sitemap: '.rtrim(config('venyou.canonical_url'), '/').'/sitemap.xml';
        } else {
            $lines[] = 'Disallow:';
        }

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $base = rtrim(config('venyou.canonical_url'), '/');
        $urls = [];

        if (app()->isProduction()) {
            foreach (['/', '/venues', '/kontak', '/faq', '/syarat-ketentuan'] as $path) {
                $urls[] = ['loc' => $base.$path, 'lastmod' => null];
            }

            if (Schema::hasTable('venues')) {
                Venue::query()->where('is_active', true)->orderBy('id')->get(['slug', 'updated_at'])
                    ->each(function (Venue $venue) use (&$urls, $base) {
                        $urls[] = ['loc' => $base.'/venues/'.$venue->slug, 'lastmod' => $venue->updated_at?->toAtomString()];
                    });
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>'.($url['lastmod'] ? '<lastmod>'.$url['lastmod'].'</lastmod>' : '').'</url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
