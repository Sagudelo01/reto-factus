<?php

namespace Tests\Feature;

use App\Exceptions\FactusException;
use App\Services\FactusClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FactusClientTest extends TestCase
{
    private function client(): FactusClient
    {
        return new FactusClient('https://factus.test', 'id', 'secret', 'user@test.co', 'pass');
    }

    private function fakeToken(string $access = 'access-123'): array
    {
        return [
            'token_type' => 'Bearer',
            'expires_in' => 3600,
            'access_token' => $access,
            'refresh_token' => 'refresh-123',
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_it_authenticates_and_caches_the_token(): void
    {
        Http::fake([
            'factus.test/oauth/token' => Http::response($this->fakeToken()),
            'factus.test/v2/numbering-ranges' => Http::response(['data' => ['data' => [['id' => 8, 'prefix' => 'SETP']]]]),
        ]);

        $ranges = $this->client()->numberingRanges();

        $this->assertSame('SETP', $ranges[0]['prefix']);
        $this->assertSame('access-123', Cache::get('factus:access_token'));

        Http::assertSent(fn ($request) => str_contains($request->url(), '/oauth/token')
            && $request['grant_type'] === 'password');
    }

    public function test_it_creates_an_invoice(): void
    {
        Http::fake([
            'factus.test/oauth/token' => Http::response($this->fakeToken()),
            'factus.test/v2/bills/validate' => Http::response([
                'status' => 'OK',
                'data' => ['number' => 'SETP990000001', 'cufe' => 'abc123', 'is_validated' => true],
            ]),
        ]);

        $result = $this->client()->createInvoice(['reference_code' => 'REF-1']);

        $this->assertSame('SETP990000001', $result['data']['number']);
        $this->assertTrue($result['data']['is_validated']);
    }

    public function test_it_decodes_the_pdf(): void
    {
        Http::fake([
            'factus.test/oauth/token' => Http::response($this->fakeToken()),
            'factus.test/v2/bills/*/download-pdf' => Http::response([
                'data' => ['pdf_base_64_encoded' => base64_encode('%PDF-1.7 demo')],
            ]),
        ]);

        $pdf = $this->client()->downloadPdf('SETP990000001');

        $this->assertStringStartsWith('%PDF', $pdf);
    }

    public function test_it_retries_once_after_a_401(): void
    {
        Cache::put('factus:access_token', 'stale-token', 3600);

        Http::fake([
            'factus.test/oauth/token' => Http::response($this->fakeToken('fresh-token')),
            'factus.test/v2/numbering-ranges' => Http::sequence()
                ->push(['message' => 'Unauthenticated'], 401)
                ->push(['data' => ['data' => [['id' => 1]]]], 200),
        ]);

        $ranges = $this->client()->numberingRanges();

        $this->assertSame(1, $ranges[0]['id']);
        $this->assertSame('fresh-token', Cache::get('factus:access_token'));
    }

    public function test_it_throws_a_factus_exception_with_validation_errors(): void
    {
        Http::fake([
            'factus.test/oauth/token' => Http::response($this->fakeToken()),
            'factus.test/v2/bills/validate' => Http::response([
                'message' => 'Datos inválidos',
                'errors' => ['customer.identification' => ['El campo es obligatorio.']],
            ], 422),
        ]);

        try {
            $this->client()->createInvoice(['reference_code' => 'REF-2']);
            $this->fail('Expected FactusException was not thrown.');
        } catch (FactusException $e) {
            $this->assertSame(422, $e->status);
            $this->assertContains('El campo es obligatorio.', $e->flatErrors());
        }
    }

    public function test_it_reads_validation_errors_nested_under_data(): void
    {
        Http::fake([
            'factus.test/oauth/token' => Http::response($this->fakeToken()),
            'factus.test/v2/bills/validate' => Http::response([
                'status' => 'Validation error',
                'message' => 'Error de validación',
                'data' => [
                    'message' => 'Error de validación',
                    'errors' => ['customer.municipality_code' => ['El campo código municipio es obligatorio.']],
                ],
            ], 422),
        ]);

        try {
            $this->client()->createInvoice(['reference_code' => 'REF-3']);
            $this->fail('Expected FactusException was not thrown.');
        } catch (FactusException $e) {
            $this->assertArrayHasKey('customer.municipality_code', $e->errors);
            $this->assertContains('Municipio: El campo código municipio es obligatorio.', $e->labeledErrors());
        }
    }
}
