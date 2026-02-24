<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate sitemap.xml for Google Search - semua halaman menu agar terindeks.
     */
    public function index(): Response
    {
        $baseUrl = rtrim(config('app.url'), '/');
        $pages = [
            ['url' => $baseUrl . '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['url' => $baseUrl . '/about', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/features', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/services', 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['url' => $baseUrl . '/services/lims', 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['url' => $baseUrl . '/services/gxp-consultation', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/services/csv', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/services/training', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/services/cqv-audit', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/services/pharmaceutical', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/services/biopharmaceutical', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/services/food-beverages', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/pricing', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => $baseUrl . '/contact', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/feedback', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/legal', 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['url' => $baseUrl . '/privacy-policy', 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['url' => $baseUrl . '/cookie', 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['url' => $baseUrl . '/terms-of-use', 'priority' => '0.5', 'changefreq' => 'yearly'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($pages as $page) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($page['url']) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $page['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $page['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
            'Charset' => 'UTF-8',
        ]);
    }
}
