<?php

namespace App\Http\Controllers;

use App\Support\SiteModules;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Landing page pública (em /home): vitrine dos módulos, uma página por módulo, carrinho e compra. */
class LandingController extends Controller
{
    public function home()
    {
        return view('site.home', ['mods' => SiteModules::all(), 'cats' => SiteModules::CATS, 'faq' => SiteModules::faq(), 'base' => SiteModules::BASE,
            'hero' => SiteModules::heroImages(), 't' => fn (string $k) => SiteModules::text($k)]);
    }

    public function module(string $slug)
    {
        $mods = SiteModules::all();
        abort_unless(isset($mods[$slug]), 404);
        return view('site.module', ['m' => $mods[$slug], 'mods' => $mods, 'base' => SiteModules::BASE]);
    }

    /** Carrinho + dados da empresa + pagar, tudo numa página pública (sem entrar no sistema). */
    public function checkout()
    {
        $mods = SiteModules::all();
        return view('site.checkout', ['mods' => $mods, 'priced' => collect($mods)->filter(fn ($m) => $m['price'])->map(fn ($m) => ['name' => $m['name'], 'price' => (float) $m['price']])->all()]);
    }

    /** Passo final: dados de pagamento por IBAN e envio do comprovativo. Acede-se só com o link (token) enviado por email. */
    public function payment(string $token)
    {
        $o = DB::table('module_orders')->where('payTokenHash', hash('sha256', $token))->first() ?? abort(404);
        return view('site.payment', ['mods' => SiteModules::all(), 'o' => $o, 'items' => json_decode($o->items, true) ?: [], 'pay' => \App\Services\Store::payment(),
            'token' => $token, 'hasProof' => (bool) $o->proofPath]);
    }

    /** Imagem enviada pelo super admin (ficam fora da pasta pública; servidas só como imagem). */
    public function image(int $id)
    {
        $img = DB::table('site_images')->find($id) ?? abort(404);
        abort_unless(Storage::disk('local')->exists($img->path), 404);
        return response()->file(Storage::disk('local')->path($img->path), ['Content-Type' => $img->mime, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'public, max-age=604800']);
    }

    public function sitemap()
    {
        $urls = array_merge([url('/home')], array_map(fn ($k) => url('/home/' . $k), array_keys(SiteModules::all())));
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . implode('', array_map(fn ($u) => '<url><loc>' . e($u) . '</loc></url>', $urls)) . '</urlset>';
        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
