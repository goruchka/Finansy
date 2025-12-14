<?php

namespace App\Message;

class GeneratePayrollPdfMessage
{
    private int $payslipId;

    public function __construct(int $payslipId)
    {
        $this->payslipId = $payslipId;
    }

    public function getPayslipId(): int
    {
        return $this->payslipId;
    }
}