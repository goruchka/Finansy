<?php

namespace App\Payroll\Service;

class PayrollCalculator
{
    /**
     * Calculate payroll results from numeric arrays.
     *
     * @param float[]                                                                    $accruals   Array of accrual amounts (gross components)
     * @param float[]                                                                    $deductions Array of deduction amounts (pre-tax deductions)
     * @param array<int,array{lower:float,upper:float|null,rate:float,fixed:float|null}> $brackets   Array of tax brackets
     *
     * @return array{gross:float,total_deductions:float,tax:float,net:float,tax_breakdown:array<int,array{lower:float,upper:float|null,rate:float,tax:float,base:float}>}
     */
    public function calculate(array $accruals, array $deductions, array $brackets): array
    {
        $gross = 0.0;
        foreach ($accruals as $a) {
            $gross += (float) $a;
        }

        $totalDeductions = 0.0;
        foreach ($deductions as $d) {
            $totalDeductions += (float) $d;
        }

        $taxable = max(0.0, $gross);

        $taxResult = $this->computeProgressiveTax($taxable, $brackets);

        $tax = $taxResult['tax'];
        $net = $gross - $totalDeductions - $tax;

        return [
            'gross' => $gross,
            'total_deductions' => $totalDeductions,
            'tax' => $tax,
            'net' => $net,
            'tax_breakdown' => $taxResult['breakdown'],
        ];
    }

    /**
     * Compute progressive tax according to brackets.
     * Brackets must be sorted by lower bound ascending.
     * Rate is provided as percent or decimal (if >1 treated as percent).
     *
     * @param array<int,array{lower:float,upper:float|null,rate:float,fixed:float|null}> $brackets
     *
     * @return array{tax:float,breakdown:array<int,array{lower:float,upper:float|null,rate:float,tax:float,base:float}>}
     */
    private function computeProgressiveTax(float $amount, array $brackets): array
    {
        $remaining = $amount;
        $tax = 0.0;
        $breakdown = [];

        foreach ($brackets as $b) {
            $lower = (float) $b['lower'];
            $upper = null !== $b['upper'] ? (float) $b['upper'] : null;
            $rate = (float) $b['rate'];
            if ($rate > 1.0) {
                $rate = $rate / 100.0;
            }
            $fixed = isset($b['fixed']) ? (float) $b['fixed'] : 0.0;

            $bandAmount = 0.0;
            if (null === $upper) {
                if ($amount > $lower) {
                    $bandAmount = $amount - $lower;
                }
            } else {
                $lowThreshold = max(0.0, $lower);
                $highThreshold = max(0.0, $upper);
                if ($amount > $lowThreshold) {
                    $bandAmount = min($amount, $highThreshold) - $lowThreshold;
                }
            }

            if ($bandAmount <= 0) {
                $breakdown[] = ['lower' => $lower, 'upper' => $upper, 'rate' => $rate, 'tax' => 0.0, 'base' => $bandAmount];
                continue;
            }

            $bandTax = $bandAmount * $rate + $fixed;
            $tax += $bandTax;
            $breakdown[] = ['lower' => $lower, 'upper' => $upper, 'rate' => $rate, 'tax' => $bandTax, 'base' => $bandAmount];
        }

        return ['tax' => $tax, 'breakdown' => $breakdown];
    }
}
