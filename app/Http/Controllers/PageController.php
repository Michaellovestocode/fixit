<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function projects(Catalog $catalog): View
    {
        $projects = $catalog->projects();
        $categories = array_values(array_unique(array_column($projects, 'category')));

        return view('pages.projects', compact('projects', 'categories'));
    }

    public function service(string $slug, Catalog $catalog): View
    {
        $service = $catalog->service($slug) ?? abort(404);

        return view('pages.service', [
            'service' => $service,
            'others' => $catalog->servicesExcept($slug),
        ]);
    }

    public function sitemap(Catalog $catalog): Response
    {
        $base = rtrim((string) config('app.url'), '/');

        $urls = [
            ['loc' => $base.'/', 'priority' => '1.0'],
            ['loc' => $base.'/services', 'priority' => '0.9'],
            ['loc' => $base.'/projects', 'priority' => '0.9'],
        ];

        foreach ($catalog->services() as $service) {
            $urls[] = ['loc' => $base.'/services/'.$service['slug'], 'priority' => '0.8'];
        }

        return response()->view('sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /contact',
            '',
            'Sitemap: '.rtrim((string) config('app.url'), '/').'/sitemap.xml',
            '',
        ]);

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}