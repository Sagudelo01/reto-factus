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
        $apiMessage = is_array($body) ? ($body['message'] ?? null) : null;
        $errors = is_array($body) && isset($body['errors']) && is_array($body['errors']) ? $body['errors'] : [];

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
        return array_merge(...array_values($this->errors)) ?: [];
    }
}
