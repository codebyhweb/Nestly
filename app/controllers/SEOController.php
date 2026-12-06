<?php

namespace app\controllers;

use core\Controller;
use core\Request;
use core\Response;
use core\Application;

class SEOController extends Controller
{
    public function sitemap(Request $request)
    {
        response()->header('Content-Type', 'application/xml');
        $baseUrl = "https://" . $_SERVER['HTTP_HOST'];
        
        $urls = [
            ['loc' => $baseUrl . '/', 'lastmod' => date('Y-m-d'), 'priority' => '1.0'],
            ['loc' => $baseUrl . '/about', 'lastmod' => date('Y-m-d'), 'priority' => '0.8'],
            ['loc' => $baseUrl . '/find-room', 'lastmod' => date('Y-m-d'), 'priority' => '0.9'],
            ['loc' => $baseUrl . '/find-roommate', 'lastmod' => date('Y-m-d'), 'priority' => '0.9'],
            ['loc' => $baseUrl . '/list-property', 'lastmod' => date('Y-m-d'), 'priority' => '0.8'],
            ['loc' => $baseUrl . '/pricing', 'lastmod' => date('Y-m-d'), 'priority' => '0.7'],
            ['loc' => $baseUrl . '/trust-safety', 'lastmod' => date('Y-m-d'), 'priority' => '0.7'],
            ['loc' => $baseUrl . '/help-center', 'lastmod' => date('Y-m-d'), 'priority' => '0.6'],
        ];

        // You can fetch dynamic listings here if needed
        // $listings = Listing::findAll();
        // foreach ($listings as $listing) {
        //     $urls[] = ['loc' => $baseUrl . '/listing/' . $listing->uuid, 'lastmod' => $listing->updated_at, 'priority' => '0.8'];
        // }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        
        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$url['loc']}</loc>\n";
            $xml .= "    <lastmod>{$url['lastmod']}</lastmod>\n";
            $xml .= "    <priority>{$url['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        
        $xml .= "</urlset>";
        return $xml;
    }

    public function robots(Request $request)
    {
        response()->header('Content-Type', 'text/plain');
        $baseUrl = "https://" . $_SERVER['HTTP_HOST'];
        
        $txt = "User-agent: *\n";
        $txt .= "Allow: /\n";
        $txt .= "Disallow: /auth/\n";
        $txt .= "Disallow: /me/\n";
        $txt .= "Disallow: /agent/\n";
        $txt .= "Disallow: /manage/\n";
        $txt .= "Disallow: /api/\n";
        $txt .= "\n";
        $txt .= "Sitemap: {$baseUrl}/sitemap.xml\n";
        
        return $txt;
    }
}
