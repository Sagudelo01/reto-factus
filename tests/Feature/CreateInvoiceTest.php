<?php

namespace Tests\Feature;

use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CreateInvoiceTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(): array
    {
        return [
            'numbering_range_id' => '389',
            'reference_code' => 'FACT-TEST-1',
            'document' => '01',
            'payment_form' => '1',
            'payment_method_code' => '10',
            'customer' => [
                'identification_document_code' => '13',
                'identification' => '123456789',
                'legal_organization_code' => '2',
                'names' => 'Juan Pérez',
                'tribute_code' => 'ZZ',
                'email' => 'juan@test.co',
                'municipality_code' => '11001',
            ],
            'items' => [
                ['code_reference' => 'A', 'name' => 'Producto A', 'quantity' => '2', 'price' => '1000', 'discount_rate' => '0', 'tax_rate' => '19', 'unit_measure_code' => '94', 'standard_code' => '999'],
            ],
        ];
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('invoices.create'))->assertRedirect(route('login'));
    }

    public function test_it_creates_and_stores_a_validated_invoice(): void
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'tok', 'expires_in' => 3600, 'token_type' => 'Bearer']),
            '*/v2/bills/validate' => Http::response([
                'status' => 'OK',
                'data' => [
                    'reference_code' => 'FACT-TEST-1',
                    'number' => 'SETP990000777',
                    'cufe' => 'cufe-xyz',
                    'is_validated' => true,
                    'validated_at' => '30-11-2026 10:00:00 AM',
                    'customer' => ['names' => 'Juan Pérez', 'identification' => '123456789'],
                    'totals' => ['total' => 2380],
                    'links' => ['public_url' => 'https://factus.test/x'],
                ],
            ]),
        ]);

        $response = $this->withSession(['demo_authenticated' => true])
            ->post(route('invoices.store'), $this->validPayload());

        $response->assertRedirect();
        $this->assertDatabaseHas('invoices', [
            'number' => 'SETP990000777',
            'cufe' => 'cufe-xyz',
            'is_validated' => true,
        ]);

        Http::assertSent(fn ($request) => str_contains($request->url(), '/v2/bills/validate')
            && $request['items'][0]['taxes'][0]['rate'] === '19.00');
    }

    public function test_validation_errors_return_to_the_form(): void
    {
        $payload = $this->validPayload();
        $payload['customer']['identification'] = '';

        $response = $this->withSession(['demo_authenticated' => true])
            ->post(route('invoices.store'), $payload);

        $response->assertSessionHasErrors('customer.identification');
    }

    public function test_document_is_defaulted_when_the_form_omits_it(): void
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'tok', 'expires_in' => 3600, 'token_type' => 'Bearer']),
            '*/v2/bills/validate' => Http::response([
                'data' => ['reference_code' => 'FACT-TEST-1', 'number' => 'SETP990000888', 'is_validated' => true, 'totals' => ['total' => 2380]],
            ], 201),
        ]);

        $payload = $this->validPayload();
        unset($payload['document']);

        $response = $this->withSession(['demo_authenticated' => true])
            ->post(route('invoices.store'), $payload);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        Http::assertSent(fn ($request) => str_contains($request->url(), '/v2/bills/validate')
            && $request['document'] === '01');
    }

    public function test_municipality_is_required(): void
    {
        $payload = $this->validPayload();
        unset($payload['customer']['municipality_code']);

        $this->withSession(['demo_authenticated' => true])
            ->post(route('invoices.store'), $payload)
            ->assertSessionHasErrors('customer.municipality_code');
    }

    public function test_dv_is_required_for_nit(): void
    {
        $payload = $this->validPayload();
        $payload['customer']['identification_document_code'] = '31';
        $payload['customer']['identification'] = '900123456';
        $payload['customer']['legal_organization_code'] = '1';
        $payload['customer']['company'] = 'ACME SAS';
        unset($payload['customer']['dv']);

        $this->withSession(['demo_authenticated' => true])
            ->post(route('invoices.store'), $payload)
            ->assertSessionHasErrors('customer.dv');
    }

    public function test_cedula_length_is_validated(): void
    {
        $payload = $this->validPayload();
        $payload['customer']['identification'] = '123213123213'; // 12 digits

        $this->withSession(['demo_authenticated' => true])
            ->post(route('invoices.store'), $payload)
            ->assertSessionHasErrors('customer.identification');
    }

    public function test_export_returns_csv_with_invoices(): void
    {
        Invoice::create(['reference_code' => 'R1', 'number' => 'SETP1', 'is_validated' => true, 'customer_name' => 'Ana', 'total' => 100]);

        $response = $this->withSession(['demo_authenticated' => true])->get(route('invoices.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv;charset=utf-8');
        $this->assertStringContainsString('SETP1', $response->getContent());
    }

    public function test_duplicate_redirects_to_create_with_prefilled_input(): void
    {
        $invoice = Invoice::create([
            'reference_code' => 'R2', 'number' => 'SETP2', 'is_validated' => true, 'total' => 50,
            'api_response' => ['data' => [
                'customer' => ['identification' => '123', 'names' => 'Ana', 'municipality' => ['code' => '11001']],
                'items' => [['name' => 'X', 'quantity' => '1', 'price' => '10', 'taxes' => [['rates' => [['rate' => '19.00']]]], 'unit_measure' => ['code' => '94'], 'standard_code' => ['code' => '999']]],
            ]],
        ]);

        $response = $this->withSession(['demo_authenticated' => true])->post(route('invoices.duplicate', $invoice));

        $response->assertRedirect(route('invoices.create'));
        $response->assertSessionHasInput('customer.identification', '123');
        $response->assertSessionHasInput('items.0.tax_rate', '19.00');
    }
}
