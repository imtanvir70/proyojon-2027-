<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('seo:sitemap_xml:v1', now()->addHour(), function () {
            $baseUrl = rtrim(config('app.url') ?: url('/'), '/');
            $nowIso = now()->toAtomString();

            $urls = [
                ['loc' => $baseUrl . '/', 'changefreq' => 'hourly', 'priority' => '1.0', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/services', 'changefreq' => 'daily', 'priority' => '0.9', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/services/ambulance', 'changefreq' => 'daily', 'priority' => '0.9', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/services/hospital', 'changefreq' => 'daily', 'priority' => '0.9', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/services/fire_service', 'changefreq' => 'daily', 'priority' => '0.8', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/services/police', 'changefreq' => 'daily', 'priority' => '0.8', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/services/pharmacy', 'changefreq' => 'daily', 'priority' => '0.8', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/blood', 'changefreq' => 'hourly', 'priority' => '0.9', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/blood/donors', 'changefreq' => 'hourly', 'priority' => '0.8', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/blood/requests', 'changefreq' => 'hourly', 'priority' => '0.8', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/missing', 'changefreq' => 'hourly', 'priority' => '0.9', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/traffic', 'changefreq' => 'always', 'priority' => '0.8', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/map', 'changefreq' => 'daily', 'priority' => '0.8', 'lastmod' => $nowIso],
                ['loc' => $baseUrl . '/privacy-policy', 'changefreq' => 'monthly', 'priority' => '0.5', 'lastmod' => $nowIso],
            ];

            $missingAlerts = DB::table('missing_alerts')
                ->where('status', 'active')
                ->select('id', 'updated_at', 'created_at')
                ->orderByDesc('id')
                ->limit(500)
                ->get();

            foreach ($missingAlerts as $alert) {
                $ts = $alert->updated_at ?? $alert->created_at ?? $nowIso;
                $urls[] = [
                    'loc' => $baseUrl . '/missing/' . $alert->id,
                    'changefreq' => 'daily',
                    'priority' => '0.7',
                    'lastmod' => \Carbon\Carbon::parse($ts)->toAtomString(),
                ];
            }

            $lines = ['<?xml version="1.0" encoding="UTF-8"?>'];
            $lines[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach ($urls as $u) {
                $lines[] = '  <url>';
                $lines[] = '    <loc>' . e($u['loc']) . '</loc>';
                $lines[] = '    <lastmod>' . e($u['lastmod']) . '</lastmod>';
                $lines[] = '    <changefreq>' . e($u['changefreq']) . '</changefreq>';
                $lines[] = '    <priority>' . e($u['priority']) . '</priority>';
                $lines[] = '  </url>';
            }
            $lines[] = '</urlset>';

            return implode("\n", $lines);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
