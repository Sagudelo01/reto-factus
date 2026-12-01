<?php

namespace Tests\Feature;

use App\Services\InvoicePayload;
use Tests\TestCase;

class InvoicePayloadTest extends TestCase
{
    private function form(): array
    {
        return [
            'reference_code' => 'FACT-1',
            'document' => '01',
            'numbering_range_id' => '389',
            'payment_form' => '1',
            'payment_method_code' => '10',
            'observation' => 'Prueba',
            'customer' => [
                'identification_document_code' => '13',
                'identification' => '123456789',
                'legal_organization_code' => '2',
                'names' => 'Juan Pérez',
                'company' => '',
                'tribute_code' => 'ZZ',
                'email' => 'juan@test.co',
                'municipality_code' => '11001',
            ],
            'items' => [
                ['code_reference' => 'A', 'name' => 'Producto A', 'quantity' => '2', 'price' => '1000', 'discount_rate' => '0', 'tax_rate' => '19', 'unit_measure_code' => '94', 'standard_code' => '999'],
                ['code_reference' => 'B', 'name' => 'Producto B', 'quantity' => '1', 'price' => '500', 'discount_rate' => '0', 'tax_rate' => '0', 'unit_measure_code' => '94', 'standard_code' => '999'],
            ],
        ];
    }

    public function test_it_builds_the_documented_structure(): void
    {
        $payload = InvoicePayload::build($this->form(), 2880.0);

        $this->assertSame(389, $payload['numbering_range_id']);
        $this->assertSame('01', $payload['document']);
        $this->assertSame('10', $payload['operation_type']);
        $this->assertSame('2880.00', $payload['payment_details'][0]['amount']);
        $this->assertSame('1', $payload['payment_details'][0]['payment_form']);

        // Natural person: has names, not company.
        $this->assertSame('Juan Pérez', $payload['customer']['names']);
        $this->assertArrayNotHasKey('company', $payload['customer']);
        $this->assertSame('CO', $payload['customer']['country_code']);
        $this->assertSame('11001', $payload['customer']['municipality_code']);

        // Items as strings, taxes only on the taxed line.
        $this->assertSame('2.00', $payload['items'][0]['quantity']);
        $this->assertSame('1000.00', $payload['items'][0]['price']);
        $this->assertSame([['code' => '01', 'rate' => '19.00']], $payload['items'][0]['taxes']);
        $this->assertArrayNotHasKey('taxes', $payload['items'][1]);
    }

    public function test_juridical_person_uses_company(): void
    {
        $form = $this->form();
        $form['customer']['legal_organization_code'] = '1';
        $form['customer']['company'] = 'ACME SAS';

        $payload = InvoicePayload::build($form, 100.0);

        $this->assertSame('ACME SAS', $payload['customer']['company']);
        $this->assertArrayNotHasKey('names', $payload['customer']);
    }
}
