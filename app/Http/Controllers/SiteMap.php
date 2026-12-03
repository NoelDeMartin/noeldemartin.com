<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\BroadcastsSiteContent;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SiteMap extends Controller
{
    use BroadcastsSiteContent;

    public function __invoke(): Response
    {
        /** @var string $content */
        $content = Cache::remember('sitemap', 3600, fn () => view('sitemap', $this->getSiteContent())->render());

        return response($content)->header('Content-Type', 'application/xml');
    }
}
