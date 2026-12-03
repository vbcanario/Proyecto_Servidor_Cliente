<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    public function test_money_format(): void
    {
        $this->assertSame('1.234,50 €', money(1234.5));
    }

    public function test_shipping_rules(): void
    {
        $this->assertSame(4.95, shipping_cost('estandar', 50.0));
        $this->assertSame(0.0, shipping_cost('estandar', 100.0));
        $this->assertSame(9.95, shipping_cost('express', 300.0));
        $this->assertSame(0.0, shipping_cost('estandar', 0.0));
    }

    public function test_size_chart_is_a_matrix_of_four_columns(): void
    {
        foreach (size_chart() as $row) {
            $this->assertCount(4, $row);
        }
    }
}
