<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ModuleOrder;
use App\Services\{Security, Store};
use App\Support\Modules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Loja de módulos do cliente: catálogo com preços, encomenda (checkout) e comprovativo de transferência por IBAN. */
class StoreController extends Controller
{
    private const OPEN = ['PENDENTE', 'COMPROVATIVO'];

    public function catalog(Request $r)
    {
        $tenant = $r->user()->tenant;
        $active = Modules::of($tenant);
        $prices = Store::prices();
        $pending = ModuleOrder::whereIn('status', self::OPEN)->get()->flatMap->moduleKeys()->all();
        $mods = [];
        foreach (Modules::CATALOG as $k => $label) {
            $mods[] = ['key' => $k, 'label' => $label, 'price' => $prices[$k], 'active' => in_array($k, $active, true), 'pending' => in_array($k, $pending, true)];
        }
        $p = Store::payment();
        return ['modules' => $mods, 'base' => Modules::BASE, 'payment' => $p + ['configured' => $p['iban'] !== ''],
            'tenant' => ['name' => $tenant->name], 'user' => ['name' => $r->user()->name, 'email' => $r->user()->email]];
    }

    public function orders()
    {
        return ModuleOrder::orderByDesc('id')->limit(50)->get();
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'modules' => 'required|array|min:1|max:20', 'modules.*' => 'string|in:' . implode(',', Modules::keys()),
            'billName' => 'required|string|min:2|max:160', 'billNif' => 'required|string|min:5|max:30',
            'billEmail' => 'required|email|max:190', 'billPhone' => 'nullable|string|max:40', 'billAddress' => 'nullable|string|max:250',
        ]);
        if (!Store::configured()) abort(422, 'Os pagamentos ainda não estão configurados. Contacte a equipe MarkSuite.');
        $tenant = $r->user()->tenant;
        $active = Modules::of($tenant);
        $prices = Store::prices();
        $busy = ModuleOrder::whereIn('status', self::OPEN)->get()->flatMap->moduleKeys()->all();
        $items = []; $total = 0.0;
        foreach (array_unique($d['modules']) as $k) {
            if (in_array($k, $active, true)) abort(422, Modules::CATALOG[$k] . ': já está activo.');
            if (in_array($k, $busy, true)) abort(422, Modules::CATALOG[$k] . ': já tem uma encomenda em curso.');
            if ($prices[$k] === null) abort(422, Modules::CATALOG[$k] . ': preço ainda não definido.');
            $items[] = ['module' => $k, 'label' => Modules::CATALOG[$k], 'price' => $prices[$k]]; // o preço vem sempre do servidor
            $total += $prices[$k];
        }
        $o = ModuleOrder::create(['userId' => $r->user()->id, 'items' => $items, 'total' => $total, 'status' => 'PENDENTE'] + array_intersect_key($d, array_flip(['billName', 'billNif', 'billEmail', 'billPhone', 'billAddress'])));
        $o->update(['reference' => 'MS-' . str_pad((string) $o->id, 5, '0', STR_PAD_LEFT)]);
        Security::event('ENCOMENDA', $r->ip(), $r->user()->email, "{$o->reference} " . number_format($total, 2) . ' Kz');
        return response()->json($o->fresh(), 201);
    }

    public function proof(Request $r, int $id)
    {
        $o = ModuleOrder::findOrFail($id);
        if (!in_array($o->status, self::OPEN, true)) abort(422, 'Esta encomenda já não aceita comprovativo.');
        $r->validate(['file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120']);
        if ($o->proofPath) Storage::disk('local')->delete($o->proofPath);
        $f = $r->file('file');
        $path = $f->storeAs('proofs/' . $o->tenantId, $o->reference . '-' . bin2hex(random_bytes(6)) . '.' . strtolower($f->getClientOriginalExtension() ?: $f->extension()));
        $o->update(['proofPath' => $path, 'proofName' => substr(preg_replace('/[^\w.\- ]/u', '_', $f->getClientOriginalName()), 0, 150), 'proofAt' => now(), 'status' => 'COMPROVATIVO']);
        Security::event('COMPROVATIVO', $r->ip(), $r->user()->email, $o->reference);
        return $o->fresh();
    }

    public function cancel(int $id)
    {
        $o = ModuleOrder::findOrFail($id);
        if (!in_array($o->status, self::OPEN, true)) abort(422, 'Esta encomenda já não pode ser cancelada.');
        $o->update(['status' => 'CANCELADO']);
        return $o->fresh();
    }
}
