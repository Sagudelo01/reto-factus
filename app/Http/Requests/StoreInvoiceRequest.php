<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'document' => $this->input('document', config('factus.defaults.document')),
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $doc = (string) $this->input('customer.identification_document_code');
            $id = (string) $this->input('customer.identification');

            if ($id === '') {
                return;
            }

            $numericDocs = ['11', '12', '13', '31', '91'];
            if (in_array($doc, $numericDocs, true) && ! ctype_digit($id)) {
                $v->errors()->add('customer.identification', 'La identificación debe contener solo números para este tipo de documento.');

                return;
            }

            if ($doc === '13' && (strlen($id) < 6 || strlen($id) > 10)) {
                $v->errors()->add('customer.identification', 'La cédula de ciudadanía debe tener entre 6 y 10 dígitos.');
            }

            if ($doc === '31' && (strlen($id) < 9 || strlen($id) > 10)) {
                $v->errors()->add('customer.identification', 'El NIT debe tener entre 9 y 10 dígitos.');
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'numbering_range_id' => ['required'],
            'reference_code' => ['required', 'string', 'max:100'],
            'document' => ['required', Rule::in(array_keys(config('factus.document_types')))],
            'observation' => ['nullable', 'string', 'max:500'],
            'payment_form' => ['required', Rule::in(array_keys(config('factus.payment_forms')))],
            'payment_method_code' => ['required', Rule::in(array_keys(config('factus.payment_methods')))],

            'customer.identification_document_code' => ['required', Rule::in(array_keys(config('factus.identification_documents')))],
            'customer.identification' => ['required', 'string', 'max:20'],
            'customer.dv' => ['nullable', 'required_if:customer.identification_document_code,31', 'digits:1'],
            'customer.legal_organization_code' => ['required', Rule::in(array_keys(config('factus.legal_organizations')))],
            'customer.company' => ['nullable', 'required_if:customer.legal_organization_code,1', 'string', 'max:150'],
            'customer.names' => ['nullable', 'required_if:customer.legal_organization_code,2', 'string', 'max:150'],
            'customer.tribute_code' => ['required', Rule::in(array_keys(config('factus.tributes')))],
            'customer.email' => ['nullable', 'email', 'max:150'],
            'customer.phone' => ['nullable', 'string', 'max:30'],
            'customer.address' => ['nullable', 'string', 'max:150'],
            'customer.municipality_code' => ['required', 'string', 'max:10'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.code_reference' => ['required', 'string', 'max:50'],
            'items.*.name' => ['required', 'string', 'max:150'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'items.*.unit_measure_code' => ['required', 'string'],
            'items.*.standard_code' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'required_if' => 'El campo :attribute es obligatorio.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'digits' => 'El campo :attribute debe tener :digits dígito(s).',
            'email' => 'El correo electrónico no es válido.',
            'in' => 'El valor seleccionado en :attribute no es válido.',
            'array' => 'Debe agregar al menos un ítem a la factura.',
            'min' => 'El campo :attribute no cumple el mínimo requerido.',
            'max' => 'El campo :attribute supera el máximo permitido.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'document' => 'tipo de documento de la factura',
            'numbering_range_id' => 'rango de numeración',
            'reference_code' => 'código de referencia',
            'payment_form' => 'forma de pago',
            'payment_method_code' => 'método de pago',
            'customer.identification_document_code' => 'tipo de documento',
            'customer.identification' => 'identificación',
            'customer.dv' => 'DV',
            'customer.municipality_code' => 'municipio',
            'customer.legal_organization_code' => 'tipo de persona',
            'customer.company' => 'razón social',
            'customer.names' => 'nombre',
            'customer.tribute_code' => 'tributo',
            'customer.email' => 'correo',
            'items' => 'ítems',
            'items.*.code_reference' => 'código',
            'items.*.name' => 'descripción',
            'items.*.quantity' => 'cantidad',
            'items.*.price' => 'precio',
            'items.*.tax_rate' => 'IVA',
        ];
    }
}
