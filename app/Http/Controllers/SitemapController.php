<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $posts = Post::published()->orderBy('updated_at', 'desc')->get();

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Homepage
        $sitemap .= $this->addUrl(route('home'), now(), 'daily', '1.0');

        // Blog Index
        $sitemap .= $this->addUrl(route('blog.index'), now(), 'daily', '0.9');

        // Blog Posts
        foreach ($posts as $post) {
            $sitemap .= $this->addUrl(
                route('blog.show', $post->slug),
                $post->updated_at,
                'weekly',
                '0.8'
            );
        }

        $sitemap .= '</urlset>';

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml');
    }

    private function addUrl($loc, $lastmod, $changefreq, $priority)
    {
        $url = "  <url>\n";
        $url .= "    <loc>" . htmlspecialchars($loc) . "</loc>\n";
        $url .= "    <lastmod>" . $lastmod->toAtomString() . "</lastmod>\n";
        $url .= "    <changefreq>" . $changefreq . "</changefreq>\n";
        $url .= "    <priority>" . $priority . "</priority>\n";
        $url .= "  </url>\n";
        return $url;
    }
}
