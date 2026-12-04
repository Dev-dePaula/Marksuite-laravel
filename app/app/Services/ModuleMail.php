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
        $cfg = config('marksuite.admin_notify');
        return $cfg ?: DB::table('super_admins')->pluck('email')->all();
    }

    public static function proofReceived(object $o, string $tenantName): void
    {
        if (!$to = self::adminEmails()) return;
        $url = rtrim(config('app.url'), '/') . '/superadmin/encomendas/' . $o->id;
        self::send($to, "Novo comprovativo: {$o->reference} · {$tenantName}",
            "A empresa {$tenantName} enviou o comprovativo da encomenda {$o->reference} (" . number_format((float) $o->total, 2, ',', '.') . " Kz).\n\nConfira o extracto bancário e confirme ou rejeite:\n{$url}");
    }

    /** Primeiro email do checkout: dados de acesso (ainda bloqueados) e link para pagar. */
    public static function welcome(string $to, string $name, string $company, string $username, string $password, string $payUrl, string $ref, float $total): void
    {
        self::send($to, "Os seus dados de acesso MarkSuite — {$ref}",
            "Olá {$name},\n\nA conta da empresa {$company} foi criada. Estes são os seus dados de acesso:\n\n  Utilizador: {$username} (ou o seu email)\n  Palavra-passe temporária: {$password}\n\n"
            . "IMPORTANTE: o acesso ao sistema só é libertado depois de confirmarmos o pagamento. No primeiro acesso terá de definir uma nova palavra-passe.\n\n"
            . "Encomenda {$ref}: " . number_format($total, 2, ',', '.') . " Kz, por transferência bancária (IBAN).\nPara ver os dados de pagamento e enviar o comprovativo:\n{$payUrl}\n\nEquipe MarkSuite");
    }

    /** Reenvio do link de pagamento (cliente voltou a pedir com o mesmo email). */
    public static function paymentLink(string $to, string $name, string $ref, float $total, string $payUrl): void
    {
        self::send($to, "Link de pagamento — {$ref}",
            "Olá {$name},\n\nA sua encomenda {$ref} (" . number_format($total, 2, ',', '.') . " Kz) aguarda pagamento.\nDados de pagamento e envio do comprovativo:\n{$payUrl}\n\nEquipe MarkSuite");
    }

    public static function paid(object $o, string $invoiceNumber, string $pdf, bool $firstAccess = false): void
    {
        $access = $firstAccess ? "\n\nO seu acesso já está libertado: entre em " . url('/app/') . " com o utilizador e a palavra-passe temporária que lhe enviámos no primeiro email (será pedido que defina uma nova)." : '';
        self::send($o->billEmail, "Pagamento confirmado — {$o->reference}",
            "Olá,\n\nRecebemos o seu pagamento ({$o->reference}) e os módulos já estão activos. Em anexo segue a fatura-recibo {$invoiceNumber}.{$access}\n\nPara continuar sem interrupções, renove no menu Módulos antes da data de validade (a subscrição é mensal).\n\nEquipe MarkSuite",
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
