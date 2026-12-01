<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class Catalogs
{
    /**
     * @return array<int, array{code: string, name: string, department: array{code: string, name: string}}>
     */
    public function municipalities(): array
    {
        return $this->fromJson('municipalities');
    }

    /**
     * @return array<int, array{code: string, name: string}>
     */
    public function measurementUnits(): array
    {
        return $this->fromJson('measurement_units');
    }

    /**
     * @return array<string, string>
     */
    public function identificationDocuments(): array
    {
        return config('factus.identification_documents');
    }

    /**
     * @return array<string, string>
     */
    public function legalOrganizations(): array
    {
        return config('factus.legal_organizations');
    }

    /**
     * @return array<string, string>
     */
    public function tributes(): array
    {
        return config('factus.tributes');
    }

    /**
     * @return array<string, string>
     */
    public function paymentForms(): array
    {
        return config('factus.payment_forms');
    }

    /**
     * @return array<string, string>
     */
    public function paymentMethods(): array
    {
        return config('factus.payment_methods');
    }

    /**
     * @return array<int, string>
     */
    public function taxRates(): array
    {
        return config('factus.tax_rates');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fromJson(string $name): array
    {
        return Cache::rememberForever("factus:catalog:{$name}", function () use ($name): array {
            $path = resource_path("catalogs/{$name}.json");

            return is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
        });
    }
}
