<?php

namespace App\Http\Middleware;

use App\Services\Security;
use App\Support\AgentSignature as Sig;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Protege as rotas usadas pelo agente de vendas: segredo forte, assinatura HMAC do pedido, janela de tempo,
 * nonce de uso único (anti-replay), lista de IPs opcional e bloqueio automático de quem insiste com assinatura errada.
 * Qualquer falha responde 404 igual para todos os motivos (não revela que a rota existe).
 */
class AgentSignature
{
    public function handle(Request $r, Closure $next)
    {
        $cfg = config('marksuite.agent');
        $secrets = array_values(array_filter([$cfg['secret'], $cfg['secret_prev']], fn ($s) => strlen((string) $s) >= 32));
        if (!$secrets) return $this->deny($r, 'agente sem segredo configurado', false);                   // fail-closed
        if ($cfg['allow_ips'] && !in_array($r->ip(), $cfg['allow_ips'], true)) return $this->deny($r, 'IP fora da lista');
        if (strlen($r->getContent()) > 8192) return $this->deny($r, 'corpo grande demais');

        $ts = (string) $r->header('X-MS-Timestamp'); $nonce = (string) $r->header('X-MS-Nonce'); $sig = (string) $r->header('X-MS-Signature');
        if (!Sig::valid($secrets, $ts, $nonce, $sig, $r->method(), '/' . ltrim($r->path(), '/'), $r->getContent())) return $this->deny($r, 'assinatura inválida');
        // Nonce de uso único: o mesmo pedido gravado por um atacante não volta a funcionar.
        if (!Cache::add('agent-nonce:' . $nonce, 1, Sig::WINDOW * 2 + 5)) return $this->deny($r, 'nonce repetido (replay)');

        return $next($r)->header('Cache-Control', 'no-store')->header('Pragma', 'no-cache');
    }

    private function deny(Request $r, string $why, bool $strike = true)
    {
        Security::event('AGENTE_RECUSADO', $r->ip(), null, $why);
        if ($strike) Security::strike($r, 'agent', 8, 15, 60); // 8 falhas em 15 min => bloqueio de 60 min
        return response()->json(['error' => 'not found'], 404);
    }
}
