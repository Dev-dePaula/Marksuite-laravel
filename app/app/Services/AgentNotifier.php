<?php

namespace App\Services;

use App\Support\AgentSignature;
use Illuminate\Support\Facades\Http;

/** Envia ao agente de vendas o pedido para avisar um cliente (vencimento do teste). Pedido assinado com HMAC; o agente entrega no WhatsApp. */
class AgentNotifier
{
    public static function configured(): bool
    {
        $c = config('marksuite.agent');
        return $c['url'] !== '' && strlen($c['notify_secret']) >= 32;
    }

    /** @param array{chatPhone:string, kind:string, company:string, endsAt:string, daysLeft:int, loginUrl:string} $payload */
    public static function trialNotice(array $payload): bool
    {
        if (!self::configured()) return false;
        $c = config('marksuite.agent');
        $path = '/internal/trial-notice';
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        try {
            $res = Http::timeout(10)->withHeaders(AgentSignature::headers($c['notify_secret'], 'POST', $path, $body))
                ->withBody($body, 'application/json')->post($c['url'] . $path);
            return $res->successful();
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }
}
