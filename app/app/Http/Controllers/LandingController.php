<?php

namespace App\Http\Controllers;

use App\Support\SiteModules;

/** Landing page pública: vitrine dos módulos e uma página por módulo, com botão de compra. */
class LandingController extends Controller
{
    public function home()
    {
        return view('site.home', ['mods' => SiteModules::all(), 'cats' => SiteModules::CATS, 'faq' => SiteModules::FAQ, 'base' => SiteModules::BASE]);
    }

    public function module(string $slug)
    {
        $mods = SiteModules::all();
        abort_unless(isset($mods[$slug]), 404);
        return view('site.module', ['m' => $mods[$slug], 'mods' => $mods, 'base' => SiteModules::BASE]);
    }

    public function sitemap()
    {
        $urls = array_merge([url('/')], array_map(fn ($k) => url('/modulos/' . $k), array_keys(SiteModules::all())));
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . implode('', array_map(fn ($u) => '<url><loc>' . e($u) . '</loc></url>', $urls)) . '</urlset>';
        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
