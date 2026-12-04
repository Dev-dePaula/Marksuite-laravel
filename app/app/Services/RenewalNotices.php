<?php

namespace App\Services;

use App\Models\Tenant;
use App\Support\Modules;
use Illuminate\Support\Facades\DB;

/** Avisos de renovação mensal: 7, 3 e 1 dia antes e no dia em que o módulo expira. Cada aviso sai uma só vez por validade. */
class RenewalNotices
{
    public static function kind(int $days): ?string
    {
        return $days <= 0 ? 'd0' : (['1' => 'd1', '3' => 'd3', '7' => 'd7'][(string) $days] ?? null);
    }

    public static function run(): array
    {
        $out = ['enviados' => 0];
        $tz = config('marksuite.timezone');
        foreach (Tenant::where('active', true)->whereNotNull('modulesExpiry')->get() as $t) {
            $byKind = [];
            foreach ($t->modulesExpiry ?? [] as $mod => $date) {
                if (!isset(Modules::CATALOG[$mod]) || !in_array($mod, $t->modules ?? [], true)) continue;
                $exp = \Carbon\Carbon::parse($date)->setTimezone($tz);
                $days = (int) now()->setTimezone($tz)->startOfDay()->diffInDays($exp->copy()->startOfDay(), false);
                if ($days < -3) continue; // expirou há mais de 3 dias: já foi avisado
                $kind = self::kind($days);
                if (!$kind) continue;
                $key = ['tenantId' => $t->id, 'module' => $mod, 'kind' => $kind, 'expiry' => $exp->format('Y-m-d')];
                if (DB::table('module_notices')->where($key)->exists()) continue;
                $byKind[$kind][] = [$key, Modules::CATALOG[$mod] . ' — ' . ($kind === 'd0' ? 'expirou' : 'válido até') . ' ' . $exp->format('d/m/Y')];
            }
            foreach ($byKind as $kind => $rows) {
                $to = DB::table('users')->where('tenantId', $t->id)->where('active', 1)->where('isOwner', 1)->value('email');
                if (!$to) continue;
                ModuleMail::renewal($to, $t->name, array_column($rows, 1), $kind);
                foreach ($rows as [$key]) DB::table('module_notices')->insert($key + ['sentAt' => now()]);
                $out['enviados']++;
            }
        }
        return $out;
    }
}
