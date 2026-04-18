<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class SeoController
{
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $base  = rtrim((string) config('app.url'), '/');
        $paths = ['/', '/academy', '/solutions', '/projects', '/about', '/contact'];
        $today = date('Y-m-d');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($paths as $p) {
            echo "  <url>\n";
            echo '    <loc>' . e($base . $p) . "</loc>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>" . ($p === '/' ? '1.0' : '0.8') . "</priority>\n";
            echo "  </url>\n";
        }
        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        $base = rtrim((string) config('app.url'), '/');
        echo "User-agent: *\nAllow: /\nSitemap: {$base}/sitemap.xml\n";
    }
}
