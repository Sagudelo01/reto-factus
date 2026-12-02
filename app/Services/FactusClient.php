<?php

namespace App\Services;

use App\Exceptions\FactusException;
use Closure;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class FactusClient
{
    private const ACCESS_KEY = 'factus:access_token';

    private const REFRESH_KEY = 'factus:refresh_token';

    public function __construct(
        private readonly string $baseUrl,
        private readonly string $clientId,
        private readonly string $clientSecret,
        private readonly string $username,
        private readonly string $password,
    ) {}

    /**
     * Return a valid access token, using the cache and refreshing or
     * re-authenticating against Factus when needed.
     */
    public function token(): string
    {
        if ($cached = Cache::get(self::ACCESS_KEY)) {
            return $cached;
        }

        if ($refresh = Cache::get(self::REFRESH_KEY)) {
            try {
                return $this->refresh($refresh);
            } catch (FactusException) {
                // Refresh token is no longer valid; fall back to a full login.
            }
        }

        return $this->authenticate();
    }

    public function authenticate(): string
    {
        return $this->storeToken(
            Http::asForm()->acceptJson()->post($this->baseUrl.'/oauth/token', [
                'grant_type' => 'password',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'username' => $this->username,
                'password' => $this->password,
            ]),
            'No se pudo autenticar con Factus.',
        );
    }

    public function refresh(string $refreshToken): string
    {
        return $this->storeToken(
            Http::asForm()->acceptJson()->post($this->baseUrl.'/oauth/token', [
                'grant_type' => 'refresh_token',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'refresh_token' => $refreshToken,
            ]),
            'No se pudo renovar la sesión con Factus.',
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function numberingRanges(): array
    {
        $response = $this->send(
            fn (string $token): Response => Http::withToken($token)->acceptJson()
                ->get($this->baseUrl.'/v2/numbering-ranges'),
        );

        if ($response->failed()) {
            throw FactusException::fromResponse('No se pudieron obtener los rangos de numeración.', $response);
        }

        return $response->json('data.data', []);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createInvoice(array $payload): array
    {
        $response = $this->send(
            fn (string $token): Response => Http::withToken($token)->acceptJson()
                ->post($this->baseUrl.'/v2/bills/validate', $payload),
        );

        if ($response->failed()) {
            throw FactusException::fromResponse('La factura no pudo ser validada ante la DIAN.', $response);
        }

        return $response->json();
    }

    /**
     * Returns the raw (decoded) PDF bytes for a validated invoice.
     */
    public function downloadPdf(string $number): string
    {
        $response = $this->send(
            fn (string $token): Response => Http::withToken($token)->acceptJson()
                ->get($this->baseUrl."/v2/bills/{$number}/download-pdf"),
        );

        if ($response->failed()) {
            throw FactusException::fromResponse('No se pudo descargar el PDF de la factura.', $response);
        }

        $encoded = $response->json('data.pdf_base_64_encoded');

        if (! is_string($encoded) || $encoded === '') {
            throw new FactusException('La respuesta de Factus no incluye el PDF de la factura.');
        }

        return base64_decode($encoded);
    }

    /**
     * Send an authenticated request, retrying once with a fresh login if the
     * token was rejected (expired or revoked server-side).
     *
     * @param  Closure(string): Response  $call
     */
    private function send(Closure $call): Response
    {
        $response = $call($this->token());

        if ($response->status() === 401) {
            Cache::forget(self::ACCESS_KEY);
            Cache::forget(self::REFRESH_KEY);
            $response = $call($this->authenticate());
        }

        return $response;
    }

    private function storeToken(Response $response, string $errorMessage): string
    {
        if ($response->failed()) {
            throw FactusException::fromResponse($errorMessage, $response);
        }

        $data = $response->json();
        $ttl = max(60, (int) ($data['expires_in'] ?? 3600) - 60);

        Cache::put(self::ACCESS_KEY, $data['access_token'], $ttl);

        if (! empty($data['refresh_token'])) {
            Cache::put(self::REFRESH_KEY, $data['refresh_token'], now()->addDays(30));
        }

        return $data['access_token'];
    }
}
