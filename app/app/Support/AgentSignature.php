<?php

namespace App\Support;

/**
 * Assinatura de pedidos entre o agente de vendas e o MarkSuite (HMAC-SHA256).
 * Canónico: timestamp \n nonce \n MÉTODO \n caminho \n sha256(corpo). O caminho e o corpo ficam presos à assinatura,
 * o timestamp limita a janela de reutilização e o nonce (guardado no servidor) impede repetir o mesmo pedido.
 */
class AgentSignature
{
    public const WINDOW = 60; // segundos de tolerância do relógio

    public static function canonical(string $ts, string $nonce, string $method, string $path, string $body): string
    {
        return implode("\n", [$ts, $nonce, strtoupper($method), $path, hash('sha256', $body)]);
    }

    public static function sign(string $secret, string $ts, string $nonce, string $method, string $path, string $body): string
    {
        return hash_hmac('sha256', self::canonical($ts, $nonce, $method, $path, $body), $secret);
    }

    /** Cabeçalhos para um pedido de saída (MarkSuite -> agente). */
    public static function headers(string $secret, string $method, string $path, string $body): array
    {
        $ts = (string) time();
        $nonce = bin2hex(random_bytes(16));
        return ['X-MS-Timestamp' => $ts, 'X-MS-Nonce' => $nonce, 'X-MS-Signature' => self::sign($secret, $ts, $nonce, $method, $path, $body)];
    }

    /** Valida contra um ou mais segredos (rotação). Comparação em tempo constante. */
    public static function valid(array $secrets, string $ts, string $nonce, string $sig, string $method, string $path, string $body): bool
    {
        if (!ctype_digit($ts) || abs(time() - (int) $ts) > self::WINDOW) return false;
        if (!preg_match('/^[A-Za-z0-9_-]{16,64}$/', $nonce) || !preg_match('/^[a-f0-9]{64}$/', $sig)) return false;
        $ok = false;
        foreach ($secrets as $s) {
            if (strlen($s) >= 32 && hash_equals(self::sign($s, $ts, $nonce, $method, $path, $body), $sig)) $ok = true; // sem "break": tempo constante
        }
        return $ok;
    }
}
