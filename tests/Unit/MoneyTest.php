<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_keeps_two_decimal_precision(): void
    {
        $this->assertSame('30.00', Money::add('10.00', '20.00'));
        $this->assertSame('7.50', Money::sub('10.00', '2.50'));
        $this->assertSame('37.50', Money::multiply('12.50', 3));
        $this->assertSame('5.00', Money::normalize('5'));
    }

    public function test_it_does_not_drift_on_repeated_addition(): void
    {
        $total = '0.00';

        for ($i = 0; $i < 3; $i++) {
            $total = Money::add($total, '0.10');
        }

        $this->assertSame('0.30', $total);
    }
}
