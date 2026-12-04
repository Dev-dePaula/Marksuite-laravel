<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/** Emails da loja de módulos. Uma falha de envio nunca derruba a acção (fica no log). */
class ModuleMail
{
    private static function send(string|array $to, string $subject, string $text, ?array $pdf = null): bool
    {
        try {
            Mail::raw($text, function ($m) use ($to, $subject, $pdf) {
                $m->to($to)->subject($subject);
                if ($pdf) $m->attachData($pdf['data'], $pdf['name'], ['mime' => 'application/pdf']);
            });
            return true;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }

    /** Destinatários do aviso ao dono da plataforma: ADMIN_NOTIFY_EMAIL ou, na falta, os super admins. */
    public static function adminEmails(): array
    {
        $cfg = array_values(array_filter(array_map('trim', explode(',', (string) env('ADMIN_NOTIFY_EMAIL', '')))));
        return $cfg ?: DB::table('super_admins')->pluck('email')->all();
    }

    public static function proofReceived(object $o, string $tenantName): void
    {
        if (!$to = self::adminEmails()) return;
        $url = rtrim(config('app.url'), '/') . '/superadmin/encomendas/' . $o->id;
        self::send($to, "Novo comprovativo: {$o->reference} · {$tenantName}",
            "A empresa {$tenantName} enviou o comprovativo da encomenda {$o->reference} (" . number_format((float) $o->total, 2, ',', '.') . " Kz).\n\nConfira o extracto bancário e confirme ou rejeite:\n{$url}");
    }

    public static function paid(object $o, string $invoiceNumber, string $pdf): void
    {
        self::send($o->billEmail, "Pagamento confirmado — {$o->reference}",
            "Olá,\n\nRecebemos o seu pagamento ({$o->reference}) e os módulos já estão activos. Em anexo segue a fatura-recibo {$invoiceNumber}.\n\nPara continuar sem interrupções, renove no menu Módulos antes da data de validade (a subscrição é mensal).\n\nEquipe MarkSuite",
            ['data' => $pdf, 'name' => 'Fatura-' . preg_replace('/[^\w-]+/', '-', $invoiceNumber) . '.pdf']);
    }

    public static function rejected(object $o, ?string $note): void
    {
        self::send($o->billEmail, "Pagamento não confirmado — {$o->reference}",
            "Olá,\n\nNão conseguimos confirmar o pagamento da encomenda {$o->reference}." . ($note ? "\nMotivo: {$note}" : '') . "\n\nPode enviar um novo comprovativo ou falar com a equipe MarkSuite.");
    }

    public static function renewal(string $to, string $company, array $lines, string $kind): void
    {
        $subject = $kind === 'd0' ? "Os seus módulos MarkSuite expiraram" : 'Renovação de módulos MarkSuite';
        $url = rtrim(config('app.url'), '/') . '/app/';
        self::send($to, $subject, "Olá,\n\nAs subscrições da empresa {$company} " . ($kind === 'd0' ? 'terminaram e os módulos abaixo foram bloqueados' : 'estão a terminar') . ":\n\n" . implode("\n", $lines)
            . "\n\nPara " . ($kind === 'd0' ? 'voltar a usar' : 'renovar') . ", entre no sistema, abra o menu Módulos, escolha o módulo e siga o pagamento por IBAN:\n{$url}\n\nEquipe MarkSuite");
    }
}
