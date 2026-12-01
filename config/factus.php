<?php

// Reference tables for Colombian electronic invoicing, taken verbatim from the
// official Factus documentation (https://developers.factus.com.co). Large tables
// (municipalities, measurement units) live as JSON under resources/catalogs.

return [

    'document_types' => [
        '01' => 'Factura electrónica de venta',
        '02' => 'Factura electrónica de venta - exportación',
        '03' => 'Instrumento electrónico de transmisión - tipo 03',
    ],

    'identification_documents' => [
        '11' => 'Registro civil',
        '12' => 'Tarjeta de identidad',
        '13' => 'Cédula de ciudadanía',
        '21' => 'Tarjeta de extranjería',
        '22' => 'Cédula de extranjería',
        '31' => 'NIT',
        '41' => 'Pasaporte',
        '42' => 'Documento de identificación extranjero',
        '47' => 'PEP',
        '48' => 'PPT (Permiso Protección Temporal)',
        '50' => 'NIT otro país',
        '91' => 'NUIP',
    ],

    'legal_organizations' => [
        '1' => 'Persona Jurídica',
        '2' => 'Persona Natural',
    ],

    'tributes' => [
        '01' => 'IVA',
        'ZZ' => 'No aplica',
    ],

    'taxes' => [
        '01' => 'IVA - Impuesto sobre las Ventas',
        '04' => 'INC - Impuesto Nacional al Consumo',
        '35' => 'ICUI - Productos ultraprocesados',
    ],

    // Common IVA rates in Colombia; the API accepts the numeric rate per item.
    'tax_rates' => ['0', '5', '19'],

    'payment_forms' => [
        '1' => 'Pago de contado',
        '2' => 'Pago a crédito',
    ],

    'payment_methods' => [
        '10' => 'Efectivo',
        '42' => 'Consignación',
        '20' => 'Cheque',
        '47' => 'Transferencia',
        '49' => 'Tarjeta Débito',
        '48' => 'Tarjeta Crédito',
        '71' => 'Bonos',
        '72' => 'Vales',
        'ZZZ' => 'Otro',
    ],

    'standard_codes' => [
        '999' => 'Estándar de adopción del contribuyente',
        '001' => 'UNSPSC',
        '020' => 'Partida Arancelaria',
        '010' => 'GTIN',
    ],

    // Document code for sales-invoice numbering ranges.
    'invoice_numbering_document' => '21',

    'defaults' => [
        'document' => '01',
        'operation_type' => '10',
        'standard_code' => '999',
        'unit_measure' => '94', // "unidad"
        'tribute' => 'ZZ',
        'tax_rate' => '19',
    ],
];
