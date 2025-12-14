<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 *
 * @ORM\Table(name="payroll_salary_calculation")
 */
class PayrollSalaryCalculation
{
    /**
     * @ORM\Id
     *
     * @ORM\GeneratedValue
     *
     * @ORM\Column(type="integer")
     */
    private int $id;

    /**
     * @ORM\ManyToOne(targetEntity="App\Entity\Employee")
     *
     * @ORM\JoinColumn(nullable=false, onDelete="CASCADE")
     */
    private Employee $employee;

    /**
     * @ORM\ManyToOne(targetEntity="App\Entity\PayrollPeriod")
     *
     * @ORM\JoinColumn(nullable=false, onDelete="CASCADE")
     */
    private PayrollPeriod $period;

    /**
     * @ORM\Column(type="decimal", precision=14, scale=2)
     */
    private float $gross;

    /**
     * @ORM\Column(type="decimal", precision=14, scale=2)
     */
    private float $totalDeductions;

    /**
     * @ORM\Column(type="decimal", precision=14, scale=2)
     */
    private float $net;

    /**
     * @ORM\Column(type="json", nullable=true)
     */
    private ?array $taxBreakdown = null;

    /**
     * @ORM\Column(type="string", length=32)
     */
    private string $status;

    /**
     * @ORM\Column(type="datetime")
     */
    private \DateTimeInterface $calculatedAt;

    // Getters and setters

    public function getId(): int
    {
        return $this->id;
    }

    public function getEmployee(): Employee
    {
        return $this->employee;
    }

    public function setEmployee(Employee $employee): self
    {
        $this->employee = $employee;

        return $this;
    }

    public function getPeriod(): PayrollPeriod
    {
        return $this->period;
    }

    public function setPeriod(PayrollPeriod $period): self
    {
        $this->period = $period;

        return $this;
    }

    public function getGross(): float
    {
        return $this->gross;
    }

    public function setGross(float $gross): self
    {
        $this->gross = $gross;

        return $this;
    }

    public function getTotalDeductions(): float
    {
        return $this->totalDeductions;
    }

    public function setTotalDeductions(float $totalDeductions): self
    {
        $this->totalDeductions = $totalDeductions;

        return $this;
    }

    public function getNet(): float
    {
        return $this->net;
    }

    public function setNet(float $net): self
    {
        $this->net = $net;

        return $this;
    }

    public function getTaxBreakdown(): ?array
    {
        return $this->taxBreakdown;
    }

    public function setTaxBreakdown(?array $taxBreakdown): self
    {
        $this->taxBreakdown = $taxBreakdown;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getCalculatedAt(): \DateTimeInterface
    {
        return $this->calculatedAt;
    }

    public function setCalculatedAt(\DateTimeInterface $calculatedAt): self
    {
        $this->calculatedAt = $calculatedAt;

        return $this;
    }
}
