<?php

namespace App\Services;

class InvoicePayload
{
    /**
     * Build the exact body expected by POST /v2/bills/validate from the
     * normalized invoice form, following the official Factus documentation.
     *
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    public static function build(array $form, float $total): array
    {
        $payload = [
            'reference_code' => $form['reference_code'],
            'document' => $form['document'] ?? config('factus.defaults.document'),
            'numbering_range_id' => (int) $form['numbering_range_id'],
            'operation_type' => config('factus.defaults.operation_type'),
            'payment_details' => [[
                'payment_form' => (string) $form['payment_form'],
                'payment_method_code' => (string) $form['payment_method_code'],
                'amount' => self::amount($total),
            ]],
            'customer' => self::customer($form['customer']),
            'items' => array_map(self::item(...), $form['items']),
        ];

        if (! empty($form['observation'])) {
            $payload['observation'] = $form['observation'];
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $customer
     * @return array<string, mixed>
     */
    private static function customer(array $customer): array
    {
        $data = [
            'identification_document_code' => (string) $customer['identification_document_code'],
            'identification' => (string) $customer['identification'],
            'legal_organization_code' => (string) $customer['legal_organization_code'],
            'tribute_code' => (string) ($customer['tribute_code'] ?: config('factus.defaults.tribute')),
            'country_code' => 'CO',
            'responsibilities' => ['R-99-PN'],
        ];

        if ((string) $customer['legal_organization_code'] === '1') {
            $data['company'] = (string) $customer['company'];
        } else {
            $data['names'] = (string) $customer['names'];
        }

        foreach (['dv', 'trade_name', 'address', 'email', 'phone', 'municipality_code'] as $optional) {
            if (! empty($customer[$optional])) {
                $data[$optional] = (string) $customer[$optional];
            }
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private static function item(array $item): array
    {
        $data = [
            'code_reference' => (string) $item['code_reference'],
            'name' => (string) $item['name'],
            'quantity' => self::amount((float) $item['quantity']),
            'discount_rate' => self::amount((float) ($item['discount_rate'] ?? 0)),
            'price' => self::amount((float) $item['price']),
            'unit_measure_code' => (string) ($item['unit_measure_code'] ?: config('factus.defaults.unit_measure')),
            'standard_code' => (string) ($item['standard_code'] ?: config('factus.defaults.standard_code')),
        ];

        $taxRate = (float) ($item['tax_rate'] ?? 0);
        if ($taxRate > 0) {
            $data['taxes'] = [['code' => '01', 'rate' => self::amount($taxRate)]];
        }

        return $data;
    }

    private static function amount(float $value): string
    {
        return number_format($value, 2, '.', '');
    }
}
