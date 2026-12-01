<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'reference_code',
        'number',
        'cufe',
        'is_validated',
        'status',
        'customer_name',
        'customer_identification',
        'total',
        'public_url',
        'api_response',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'is_validated' => 'boolean',
            'total' => 'decimal:2',
            'api_response' => 'array',
            'validated_at' => 'datetime',
        ];
    }

    /**
     * Build an invoice record from the Factus "create and validate" response.
     *
     * @param  array<string, mixed>  $response
     */
    public static function fromFactusResponse(array $response): self
    {
        $data = $response['data'] ?? [];
        $customer = $data['customer'] ?? [];
        $totals = $data['totals'] ?? [];
        $links = $data['links'] ?? [];

        $name = trim(($customer['names'] ?? '').' '.($customer['company'] ?? ''));

        return self::updateOrCreate(
            ['reference_code' => $data['reference_code'] ?? ''],
            [
                'number' => $data['number'] ?? null,
                'cufe' => $data['cufe'] ?? null,
                'is_validated' => (bool) ($data['is_validated'] ?? false),
                'status' => ($data['is_validated'] ?? false) ? 'Validada' : 'Pendiente',
                'customer_name' => $name !== '' ? $name : ($customer['graphic_representation_name'] ?? null),
                'customer_identification' => $customer['identification'] ?? null,
                'total' => (float) ($totals['total'] ?? 0),
                'public_url' => $links['public_url'] ?? null,
                'api_response' => $response,
                'validated_at' => ! empty($data['validated_at']) ? now() : null,
            ],
        );
    }
}
