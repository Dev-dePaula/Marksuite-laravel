<?php

namespace App\Services;

use Dompdf\Dompdf;
use Illuminate\Support\Facades\DB;

/** Fatura-recibo das compras de módulos: numeração sequencial por ano e PDF gerado no servidor. */
class Invoice
{
    /** Atribui o número (uma só vez) e devolve-o. */
    public static function number(int $orderId): string
    {
        return DB::transaction(function () use ($orderId) {
            $o = DB::table('module_orders')->where('id', $orderId)->first();
            if ($o->invoiceNumber) return $o->invoiceNumber;
            $key = 'invoice_seq_' . now()->year;
            $n = (int) DB::table('platform_settings')->where('key', $key)->value('value') + 1;
            DB::table('platform_settings')->updateOrInsert(['key' => $key], ['value' => (string) $n]);
            $num = 'FR ' . now()->year . '/' . str_pad((string) $n, 5, '0', STR_PAD_LEFT);
            DB::table('module_orders')->where('id', $orderId)->update(['invoiceNumber' => $num, 'invoiceAt' => now()]);
            return $num;
        });
    }

    /** PDF da fatura-recibo (só para encomendas pagas). O chamador já validou quem pode ver a encomenda. */
    public static function pdf(int $orderId): string
    {
        $o = DB::table('module_orders')->where('id', $orderId)->first();
        $items = json_decode($o->items, true) ?: [];
        $iss = Store::issuer();
        $e = fn ($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        $kz = fn ($n) => number_format((float) $n, 2, ',', '.') . ' Kz';
        $rows = '';
        foreach ($items as $i) {
            $per = !empty($i['until']) ? 'Válido até ' . \Carbon\Carbon::parse($i['until'])->format('d/m/Y') : '1 mês';
            $rows .= '<tr><td>' . $e($i['label']) . '</td><td>' . $e($per) . '</td><td class="r">' . $kz($i['price']) . '</td></tr>';
        }
        $html = '<html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#111}h1{font-size:20px;margin:0}table{width:100%;border-collapse:collapse;margin-top:14px}'
            . 'th,td{padding:7px 6px;border-bottom:1px solid #ddd;text-align:left}.r{text-align:right}.mut{color:#666;font-size:11px}.box{width:48%;display:inline-block;vertical-align:top}</style></head><body>'
            . '<h1>Fatura-Recibo ' . $e($o->invoiceNumber) . '</h1><p class="mut">Data: ' . \Carbon\Carbon::parse($o->paidAt ?? now())->format('d/m/Y') . ' · Ref. da encomenda ' . $e($o->reference) . '</p>'
            . '<div class="box"><strong>Emitente</strong><br>' . $e($iss['name'] ?: 'MarkSuite') . '<br>' . ($iss['nif'] ? 'NIF: ' . $e($iss['nif']) . '<br>' : '') . $e($iss['address']) . '</div>'
            . '<div class="box"><strong>Cliente</strong><br>' . $e($o->billName) . '<br>NIF: ' . $e($o->billNif) . '<br>' . $e($o->billAddress) . '<br>' . $e($o->billEmail) . '</div>'
            . '<table><tr><th>Descrição</th><th>Período</th><th class="r">Valor</th></tr>' . $rows
            . '<tr><td colspan="2"><strong>Total pago</strong></td><td class="r"><strong>' . $kz($o->total) . '</strong></td></tr></table>'
            . '<p>Pago por transferência bancária (IBAN) e confirmado em ' . \Carbon\Carbon::parse($o->paidAt ?? now())->format('d/m/Y') . '.</p>'
            . ($iss['ivaNote'] ? '<p class="mut">' . $e($iss['ivaNote']) . '</p>' : '')
            . '<p class="mut">Subscrição mensal de módulos MarkSuite. Para renovar, abra o menu Módulos no sistema.</p></body></html>';
        $d = new Dompdf(['isRemoteEnabled' => false, 'defaultFont' => 'DejaVu Sans']);
        $d->loadHtml($html, 'UTF-8');
        $d->setPaper('A4');
        $d->render();
        return $d->output();
    }
}
