<?php

namespace App\Services;

class InvoiceCalculator
{
    /**
     * Compute line and invoice totals from raw item inputs. Factus recalculates
     * the authoritative totals server-side; this mirrors that math for the UI
     * preview and is covered by unit tests.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array{gross: float, discount: float, taxable: float, tax: float, total: float, lines: array<int, array<string, float>>}
     */
    public static function totals(array $items): array
    {
        $gross = $discount = $taxable = $tax = 0.0;
        $lines = [];

        foreach ($items as $index => $item) {
            $quantity = (float) ($item['quantity'] ?? 0);
            $price = (float) ($item['price'] ?? 0);
            $discountRate = (float) ($item['discount_rate'] ?? 0);
            $taxRate = (float) ($item['tax_rate'] ?? 0);

            $lineGross = $quantity * $price;
            $lineDiscount = $lineGross * $discountRate / 100;
            $lineTaxable = $lineGross - $lineDiscount;
            $lineTax = $lineTaxable * $taxRate / 100;

            $gross += $lineGross;
            $discount += $lineDiscount;
            $taxable += $lineTaxable;
            $tax += $lineTax;

            $lines[$index] = [
                'gross' => round($lineGross, 2),
                'discount' => round($lineDiscount, 2),
                'taxable' => round($lineTaxable, 2),
                'tax' => round($lineTax, 2),
                'total' => round($lineTaxable + $lineTax, 2),
            ];
        }

        return [
            'gross' => round($gross, 2),
            'discount' => round($discount, 2),
            'taxable' => round($taxable, 2),
            'tax' => round($tax, 2),
            'total' => round($taxable + $tax, 2),
            'lines' => $lines,
        ];
    }
}
