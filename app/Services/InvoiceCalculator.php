<?php
namespace App\Services;

class InvoiceCalculator
{
    public function summarize(array $items): array
    {
        $totalNet = 0; $totalVat = 0; $totalGross = 0; $out = [];

        foreach ($items as $it) {
            $qty  = (float) $it['quantity'];
            $unit = (float) $it['unit_price_netto'];
            $rate = (float) $it['vat_rate'];

            $net   = round($qty * $unit, 2);
            $vat   = round($net * ($rate/100), 2);
            $gross = round($net + $vat, 2);

            $out[] = array_merge(['unit' => $it['unit'] ?? 'szt.'], $it, [
                'value_netto'  => $net,
                'value_vat'    => $vat,
                'value_brutto' => $gross,
            ]);

            $totalNet  += $net;
            $totalVat  += $vat;
            $totalGross+= $gross;
        }

        return [
            'items'        => $out,
            'total_netto'  => round($totalNet, 2),
            'total_vat'    => round($totalVat, 2),
            'total_brutto' => round($totalGross, 2),
        ];
    }
}
