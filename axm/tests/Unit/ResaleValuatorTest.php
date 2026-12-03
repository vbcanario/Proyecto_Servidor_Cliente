<?php

namespace Tests\Unit;

use App\Services\ResaleValuator;
use PHPUnit\Framework\TestCase;

class ResaleValuatorTest extends TestCase
{
    public function test_better_condition_gives_higher_value(): void
    {
        $low = (new ResaleValuator(150, 4, false, false, true, 'media'))->base();
        $high = (new ResaleValuator(150, 9, false, false, true, 'media'))->base();

        $this->assertGreaterThan($low, $high);
    }

    public function test_extras_and_demand_raise_value_and_missing_proof_lowers_it(): void
    {
        $plain = (new ResaleValuator(100, 8, false, false, true, 'media'))->base();
        $extras = (new ResaleValuator(100, 8, true, true, true, 'alta'))->base();
        $noProof = (new ResaleValuator(100, 8, false, false, false, 'media'))->base();

        $this->assertGreaterThan($plain, $extras);
        $this->assertLessThan($plain, $noProof);
    }

    public function test_range_is_ordered_and_minimum_condition_is_enforced(): void
    {
        $v = new ResaleValuator(130, 8, true, false, false, 'alta');
        $range = $v->range();

        $this->assertLessThan($range['max'], $range['min']);
        $this->assertTrue($v->meetsMinimum());
        $this->assertFalse((new ResaleValuator(130, 3, true, true, true, 'alta'))->meetsMinimum());
    }
}
