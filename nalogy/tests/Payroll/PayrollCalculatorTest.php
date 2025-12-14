<?php

use App\Payroll\Service\PayrollCalculator;
use PHPUnit\Framework\TestCase;

class PayrollCalculatorTest extends TestCase
{
    public function testProgressiveTaxCalculation(): void
    {
        $calc = new PayrollCalculator();

        $accruals = [6000.0];
        $deductions = [200.0];

        // brackets: 0-1000 @10%, 1000-5000 @20%, 5000+ @30%
        $brackets = [
            ['lower' => 0.0, 'upper' => 1000.0, 'rate' => 10.0, 'fixed' => null],
            ['lower' => 1000.0, 'upper' => 5000.0, 'rate' => 20.0, 'fixed' => null],
            ['lower' => 5000.0, 'upper' => null, 'rate' => 30.0, 'fixed' => null],
        ];

        $result = $calc->calculate($accruals, $deductions, $brackets);

        // expected tax: 1000*0.1 + 4000*0.2 + 1000*0.3 = 100 + 800 + 300 = 1200
        $this->assertEqualsWithDelta(1200.0, $result['tax'], 0.01);
        $this->assertEqualsWithDelta(6000.0, $result['gross'], 0.01);
        $this->assertEqualsWithDelta(200.0, $result['total_deductions'], 0.01);
        $this->assertEqualsWithDelta(4600.0, $result['net'], 0.01);
    }
}
