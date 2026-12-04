<?php

namespace App\Http\Middleware;

use App\Support\Modules;
use Closure;
use Illuminate\Http\Request;

/**
 * Bloqueia a API dos módulos que a empresa não contratou. Leituras (GET) devolvem lista vazia para que páginas
 * partilhadas (Centro de Comando, Relatórios) continuem a abrir; qualquer escrita responde 403 MODULE_LOCKED.
 */
class ModuleGate
{
    public function handle(Request $request, Closure $next)
    {
        $seg = $request->segment(2); // api/{seg}/...
        $need = Modules::ROUTES[$seg] ?? null;
        if ($need && $request->user()?->tenant) {
            $tenant = $request->user()->tenant;
            if (!array_intersect($need, Modules::of($tenant))) {
                if ($request->isMethod('GET')) return response()->json([]);
                return response()->json(['error' => 'Módulo não contratado. Fale com a equipe MarkSuite para o activar.', 'code' => 'MODULE_LOCKED', 'module' => $need[0]], 403);
            }
        }
        return $next($request);
    }
}
