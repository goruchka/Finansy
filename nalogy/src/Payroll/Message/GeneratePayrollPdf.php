<?php

namespace App\Payroll\Message;

class GeneratePayrollPdf
{
    private int $calculationId;

    public function __construct(int $calculationId)
    {
        $this->calculationId = $calculationId;
    }

    public function getCalculationId(): int
    {
        return $this->calculationId;
    }
}
