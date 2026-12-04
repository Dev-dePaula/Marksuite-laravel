<?php

namespace App\Http\Middleware;

use App\Support\Tenancy;
use Closure;
use Illuminate\Http\Request;

/** Fixa o tenant do utilizador autenticado para todo o pedido (isolamento multi-empresa). */
class TenantContext
{
    /** Teste gratuito terminado (plano "teste" com data passada). Desligável com TRIAL_ENFORCE=false. */
    public static function trialExpired($tenant): bool
    {
        return config('marksuite.trial_enforce') && $tenant->plan === 'teste' && $tenant->trialEndsAt && $tenant->trialEndsAt->isPast();
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || !$user->active) return response()->json(['error' => 'Sessão inválida.'], 401);
        $tenant = $user->tenant;
        if (!$tenant || !$tenant->active) return response()->json(['error' => 'Conta suspensa. Contacte o suporte.'], 403);
        if ($tenant->pendingPayment) return response()->json(['error' => 'O acesso é libertado assim que o seu pagamento for confirmado.', 'code' => 'PAYMENT_PENDING'], 403);
        // Rotas que continuam abertas mesmo com conta bloqueada pelo teste/senha temporária (para o cliente ver o estado, trocar a senha e sair)
        $open = $request->is('api/auth/me', 'api/auth/password', 'api/auth/logout');
        if (!$open && $user->mustChangePassword) return response()->json(['error' => 'Defina a sua palavra-passe pessoal para continuar.', 'code' => 'PASSWORD_CHANGE_REQUIRED'], 403);
        // A loja de módulos fica aberta mesmo com o teste terminado: é por ela que o cliente passa a pagante.
        $buy = $request->is('api/store', 'api/store/*');
        if (!$open && !$buy && self::trialExpired($tenant)) return response()->json(['error' => 'O seu teste terminou. Fale com a equipe MarkSuite para adquirir o sistema.', 'code' => 'TRIAL_EXPIRED'], 403);
        Tenancy::set((int) $user->tenantId);
        try {
            return $next($request);
        } finally {
            Tenancy::set(null);
        }
    }
}
