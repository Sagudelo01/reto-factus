<?php

namespace App\Exceptions;

use Illuminate\Http\Client\Response;
use RuntimeException;

class FactusException extends RuntimeException
{
    /**
     * @param  array<string, array<int, string>>  $errors
     */
    public function __construct(
        string $message,
        public readonly array $errors = [],
        public readonly ?int $status = null,
    ) {
        parent::__construct($message);
    }

    public static function fromResponse(string $message, Response $response): self
    {
        $body = $response->json();
        $body = is_array($body) ? $body : [];

        // Factus places the message and validation errors either at the top
        // level or nested under "data".
        $apiMessage = $body['message'] ?? ($body['data']['message'] ?? null);
        $errors = $body['errors'] ?? ($body['data']['errors'] ?? []);
        $errors = is_array($errors) ? $errors : [];

        return new self(
            $apiMessage ? "{$message} {$apiMessage}" : $message,
            self::normalizeErrors($errors),
            $response->status(),
        );
    }

    /**
     * @param  array<mixed>  $errors
     * @return array<string, array<int, string>>
     */
    private static function normalizeErrors(array $errors): array
    {
        $normalized = [];
        foreach ($errors as $field => $messages) {
            $normalized[(string) $field] = is_array($messages) ? array_map('strval', $messages) : [(string) $messages];
        }

        return $normalized;
    }

    /**
     * @return array<int, string>
     */
    public function flatErrors(): array
    {
        return $this->errors ? array_merge(...array_values($this->errors)) : [];
    }

    private const FIELD_LABELS = [
        'document' => 'Tipo de documento de la factura',
        'numbering_range_id' => 'Rango de numeración',
        'reference_code' => 'Código de referencia',
        'customer.identification' => 'Identificación',
        'customer.identification_document_code' => 'Tipo de documento',
        'customer.dv' => 'DV',
        'customer.names' => 'Nombre',
        'customer.company' => 'Razón social',
        'customer.email' => 'Correo',
        'customer.municipality_code' => 'Municipio',
        'customer.legal_organization_code' => 'Tipo de persona',
        'customer.tribute_code' => 'Tributo',
    ];

    /**
     * Error messages prefixed with a readable field label.
     *
     * @return array<int, string>
     */
    public function labeledErrors(): array
    {
        $out = [];
        foreach ($this->errors as $field => $messages) {
            $label = self::FIELD_LABELS[$field] ?? null;
            foreach ($messages as $message) {
                $out[] = $label ? "{$label}: {$message}" : $message;
            }
        }

        return $out ?: [$this->getMessage()];
    }
}
