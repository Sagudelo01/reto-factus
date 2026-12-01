<?php

namespace Tests\Unit;

use App\Services\InvoiceCalculator;
use PHPUnit\Framework\TestCase;

class InvoiceCalculatorTest extends TestCase
{
    public function test_single_item_with_tax(): void
    {
        $totals = InvoiceCalculator::totals([
            ['quantity' => 2, 'price' => 1000, 'tax_rate' => 19],
        ]);

        $this->assertSame(2000.0, $totals['gross']);
        $this->assertSame(2000.0, $totals['taxable']);
        $this->assertSame(380.0, $totals['tax']);
        $this->assertSame(2380.0, $totals['total']);
    }

    public function test_item_with_discount_and_tax(): void
    {
        $totals = InvoiceCalculator::totals([
            ['quantity' => 1, 'price' => 1000, 'discount_rate' => 10, 'tax_rate' => 19],
        ]);

        $this->assertSame(1000.0, $totals['gross']);
        $this->assertSame(100.0, $totals['discount']);
        $this->assertSame(900.0, $totals['taxable']);
        $this->assertSame(171.0, $totals['tax']);
        $this->assertSame(1071.0, $totals['total']);
    }

    public function test_multiple_items_are_summed(): void
    {
        $totals = InvoiceCalculator::totals([
            ['quantity' => 2, 'price' => 1000, 'tax_rate' => 19],
            ['quantity' => 3, 'price' => 500, 'tax_rate' => 5],
        ]);

        $this->assertSame(3500.0, $totals['gross']);
        $this->assertSame(3500.0, $totals['taxable']);
        $this->assertSame(455.0, $totals['tax']); // 380 + 75
        $this->assertSame(3955.0, $totals['total']);
        $this->assertCount(2, $totals['lines']);
        $this->assertSame(2380.0, $totals['lines'][0]['total']);
    }

    public function test_tax_free_item(): void
    {
        $totals = InvoiceCalculator::totals([
            ['quantity' => 4, 'price' => 2500, 'tax_rate' => 0],
        ]);

        $this->assertSame(10000.0, $totals['taxable']);
        $this->assertSame(0.0, $totals['tax']);
        $this->assertSame(10000.0, $totals['total']);
    }
}
