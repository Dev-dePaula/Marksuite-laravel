<?php

namespace App\Http\Controllers;

use App\Services\Security;
use App\Support\{Modules, SiteModules};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Super admin: "Editar home" — textos, preços, visibilidade, funcionalidades, imagens e perguntas da landing. */
class HomeAdminController extends Controller
{
    private const MAX_IMAGES_PER_MODULE = 8;

    private function who(Request $r): string { return $r->attributes->get('sa')->email; }

    public function index()
    {
        $texts = [];
        foreach (SiteModules::TEXTS as $k => [$label]) $texts[$k] = ['label' => $label, 'value' => SiteModules::text($k)];
        $faqText = implode("\n\n", array_map(fn ($f) => $f[0] . "\n" . $f[1], SiteModules::faq()));
        return view('superadmin.home', ['texts' => $texts, 'mods' => SiteModules::all(true), 'hero' => SiteModules::heroImages(), 'faqText' => $faqText]);
    }

    public function saveTexts(Request $r)
    {
        $rules = [];
        foreach (array_keys(SiteModules::TEXTS) as $k) $rules[$k] = 'nullable|string|max:400';
        $d = $r->validate($rules);
        foreach ($d as $k => $v) DB::table('platform_settings')->updateOrInsert(['key' => 'site_' . $k], ['value' => trim((string) $v)]);
        Security::event('SA_HOME', $r->ip(), $this->who($r), 'textos da home');
        return back()->with('ok', 'Textos guardados. Campo vazio volta ao texto original.');
    }

    /** Preço (Kz) e visibilidade de todos os módulos de uma vez. */
    public function saveModules(Request $r)
    {
        $d = $r->validate(['price' => 'sometimes|array', 'price.*' => 'nullable|numeric|min:0|max:999999999', 'show' => 'sometimes|array']);
        foreach (Modules::keys() as $k) {
            if (array_key_exists($k, $d['price'] ?? [])) {
                $v = $d['price'][$k];
                DB::table('module_prices')->updateOrInsert(['module' => $k], ['price' => ($v === null || $v === '') ? null : round((float) $v, 2), 'updated_at' => now(), 'created_at' => now()]);
            }
            $visible = isset(($d['show'] ?? [])[$k]) ? 1 : 0;
            DB::table('site_modules')->updateOrInsert(['module' => $k], ['visible' => $visible, 'updated_at' => now()]);
        }
        Security::event('SA_HOME', $r->ip(), $this->who($r), 'preços e visibilidade dos módulos');
        return back()->with('ok', 'Preços e visibilidade guardados.');
    }

    public function saveFaq(Request $r)
    {
        $d = $r->validate(['faq' => 'nullable|string|max:8000']);
        $list = [];
        foreach (preg_split('/\R{2,}/', trim((string) ($d['faq'] ?? ''))) as $block) {
            $lines = preg_split('/\R/', trim($block), 2);
            if (count($lines) === 2 && trim($lines[0]) !== '' && trim($lines[1]) !== '') $list[] = [trim($lines[0]), trim($lines[1])];
        }
        if ($list) DB::table('platform_settings')->updateOrInsert(['key' => 'site_faq'], ['value' => json_encode($list, JSON_UNESCAPED_UNICODE)]);
        else DB::table('platform_settings')->where('key', 'site_faq')->delete(); // vazio = perguntas originais
        Security::event('SA_HOME', $r->ip(), $this->who($r), 'perguntas frequentes');
        return back()->with('ok', $list ? count($list) . ' pergunta(s) guardada(s).' : 'Perguntas repostas ao original.');
    }

    // ---------- um módulo ----------
    public function module(string $key)
    {
        $mods = SiteModules::all(true);
        abort_unless(isset($mods[$key]), 404);
        $m = $mods[$key];
        $itemsText = implode("\n", array_map(fn ($i) => $i[0] . ' | ' . $i[1], $m['items']));
        return view('superadmin.home-module', ['m' => $m, 'itemsText' => $itemsText]);
    }

    public function saveModule(Request $r, string $key)
    {
        abort_unless(isset(Modules::CATALOG[$key]), 404);
        $d = $r->validate(['tag' => 'nullable|string|max:220', 'items' => 'nullable|string|max:6000']);
        $items = [];
        foreach (preg_split('/\R/', (string) ($d['items'] ?? '')) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            [$t, $x] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if ($t !== '') $items[] = [mb_substr($t, 0, 80), mb_substr($x, 0, 300)];
        }
        DB::table('site_modules')->updateOrInsert(['module' => $key], ['tag' => trim((string) ($d['tag'] ?? '')) ?: null,
            'items' => $items ? json_encode($items, JSON_UNESCAPED_UNICODE) : null, 'updated_at' => now()]);
        Security::event('SA_HOME', $r->ip(), $this->who($r), "módulo $key editado");
        return back()->with('ok', 'Módulo guardado. Campos vazios voltam ao texto original.');
    }

    // ---------- imagens (de um módulo, ou do topo quando module = "topo") ----------
    public function upload(Request $r, string $module)
    {
        abort_unless($module === 'topo' || isset(Modules::CATALOG[$module]), 404);
        $r->validate(['image' => 'required|file|mimes:jpg,jpeg,png,webp|max:4096', 'caption' => 'nullable|string|max:160']);
        $key = $module === 'topo' ? null : $module;
        $count = DB::table('site_images')->where('module', $key)->count();
        $max = $key === null ? 3 : self::MAX_IMAGES_PER_MODULE;
        if ($count >= $max) return back()->with('err', "Limite de $max imagens. Apague uma antes de enviar outra.");
        $f = $r->file('image');
        $ext = strtolower($f->guessExtension() ?: $f->getClientOriginalExtension());
        $mime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][$ext] ?? null;
        if (!$mime) return back()->with('err', 'Formato não permitido (use JPG, PNG ou WEBP).');
        $path = $f->storeAs('site', bin2hex(random_bytes(10)) . '.' . $ext);
        DB::table('site_images')->insert(['module' => $key, 'path' => $path, 'mime' => $mime, 'caption' => trim((string) $r->input('caption')) ?: null, 'createdAt' => now()]);
        Security::event('SA_HOME', $r->ip(), $this->who($r), "imagem enviada ($module)");
        return back()->with('ok', 'Imagem enviada.');
    }

    public function deleteImage(Request $r, int $id)
    {
        $img = DB::table('site_images')->find($id) ?? abort(404);
        Storage::disk('local')->delete($img->path);
        DB::table('site_images')->where('id', $id)->delete();
        Security::event('SA_HOME', $r->ip(), $this->who($r), "imagem $id apagada");
        return back()->with('ok', 'Imagem apagada.');
    }

    public function resetModule(Request $r, string $key)
    {
        abort_unless(isset(Modules::CATALOG[$key]), 404);
        DB::table('site_modules')->where('module', $key)->update(['tag' => null, 'items' => null, 'updated_at' => now()]);
        return back()->with('ok', 'Texto do módulo reposto ao original.');
    }
}
