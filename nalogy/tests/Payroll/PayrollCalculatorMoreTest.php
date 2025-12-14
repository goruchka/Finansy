<?php

use App\Payroll\Service\PayrollCalculator;
use PHPUnit\Framework\TestCase;

class PayrollCalculatorMoreTest extends TestCase
{
    public function testOvertimeAndProratedAccruals(): void
    {
        $calc = new PayrollCalculator();

        // base salary + overtime component
        $accruals = [3000.0, 500.0]; // 500 overtime
        // prorated: half-month base (simulate by passing 1500)
        $accruals[] = 1500.0;

        $deductions = [100.0];

        $brackets = [
            ['lower' => 0.0, 'upper' => 2000.0, 'rate' => 10.0, 'fixed' => null],
            ['lower' => 2000.0, 'upper' => 4000.0, 'rate' => 20.0, 'fixed' => null],
            ['lower' => 4000.0, 'upper' => null, 'rate' => 30.0, 'fixed' => null],
        ];

        $result = $calc->calculate($accruals, $deductions, $brackets);

        $this->assertEqualsWithDelta(5000.0, $result['gross'], 0.01);
        // tax: 2000@10% =200, 2000@20%=400, 1000@30%=300 => 900
        $this->assertEqualsWithDelta(900.0, $result['tax'], 0.01);
        $this->assertEqualsWithDelta(5000.0 - 100.0 - 900.0, $result['net'], 0.01);
    }

    public function testBracketBoundary(): void
    {
        $calc = new PayrollCalculator();

        $accruals = [5000.0];
        $deductions = [];

        $brackets = [
            ['lower' => 0.0, 'upper' => 1000.0, 'rate' => 10.0, 'fixed' => null],
            ['lower' => 1000.0, 'upper' => 5000.0, 'rate' => 20.0, 'fixed' => null],
            ['lower' => 5000.0, 'upper' => null, 'rate' => 30.0, 'fixed' => null],
        ];

        $result = $calc->calculate($accruals, $deductions, $brackets);

        // tax: 1000*0.1 + 4000*0.2 = 100 + 800 = 900
        $this->assertEqualsWithDelta(900.0, $result['tax'], 0.01);
    }

    public function testZeroIncome(): void
    {
        $calc = new PayrollCalculator();

        $accruals = [0.0];
        $deductions = [50.0];

        $brackets = [
            ['lower' => 0.0, 'upper' => null, 'rate' => 10.0, 'fixed' => null],
        ];

        $result = $calc->calculate($accruals, $deductions, $brackets);

        $this->assertEqualsWithDelta(0.0, $result['tax'], 0.01);
        $this->assertEqualsWithDelta(-50.0, $result['net'], 0.01);
    }
}
