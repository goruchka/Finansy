<?php

namespace App\Service;

use App\Entity\Employee;
use App\Entity\PayrollAccrual;
use App\Entity\PayrollDeduction;
use App\Entity\PayrollPeriod;
use App\Entity\PayrollSalaryCalculation;
use Doctrine\ORM\EntityManagerInterface;

class PayrollCalculationService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function calculateSalary(Employee $employee, PayrollPeriod $period): PayrollSalaryCalculation
    {
        $accruals = $this->entityManager->getRepository(PayrollAccrual::class)
            ->findBy(['employee' => $employee, 'period' => $period]);

        $deductions = $this->entityManager->getRepository(PayrollDeduction::class)
            ->findBy(['employee' => $employee, 'period' => $period]);

        $gross = $this->calculateGross($accruals);
        $totalDeductions = $this->calculateDeductions($deductions);
        $net = $gross - $totalDeductions;

        $taxBreakdown = $this->calculateTaxes($gross);

        $calculation = new PayrollSalaryCalculation();
        $calculation->setEmployee($employee)
                    ->setPeriod($period)
                    ->setGross($gross)
                    ->setTotalDeductions($totalDeductions)
                    ->setNet($net)
                    ->setTaxBreakdown($taxBreakdown)
                    ->setStatus('calculated')
                    ->setCalculatedAt(new \DateTime());

        $this->entityManager->persist($calculation);
        $this->entityManager->flush();

        return $calculation;
    }

    private function calculateGross(array $accruals): float
    {
        $gross = 0.0;
        foreach ($accruals as $accrual) {
            $gross += $accrual->getAmount();
        }

        return $gross;
    }

    private function calculateDeductions(array $deductions): float
    {
        $total = 0.0;
        foreach ($deductions as $deduction) {
            $total += $deduction->getAmount();
        }

        return $total;
    }

    private function calculateTaxes(float $gross): array
    {
        // Example progressive tax calculation
        $taxBrackets = [
            ['rate' => 0.1, 'limit' => 1000],
            ['rate' => 0.2, 'limit' => 5000],
            ['rate' => 0.3, 'limit' => null],
        ];

        $taxes = [];
        $remaining = $gross;

        foreach ($taxBrackets as $bracket) {
            if (null === $bracket['limit'] || $remaining > 0) {
                $taxable = $bracket['limit'] ? min($remaining, $bracket['limit']) : $remaining;
                $taxAmount = $taxable * $bracket['rate'];
                $taxes[] = ['rate' => $bracket['rate'], 'amount' => $taxAmount];
                $remaining -= $taxable;
            }
        }

        return $taxes;
    }
}
