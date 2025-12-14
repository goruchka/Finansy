<?php

namespace App\Payroll\Entity;

use App\Entity\Employee;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'payroll_salary_calculation')]
class SalaryCalculation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    /** @phpstan-ignore-next-line */
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Employee::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Employee $employee;

    #[ORM\ManyToOne(targetEntity: PayrollPeriod::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private PayrollPeriod $period;

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $gross = '0.00';

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $totalDeductions = '0.00';

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $net = '0.00';

    /** @var array<int,array{lower:float,upper:float|null,rate:float,tax:float,base:float}>|null */
    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $taxBreakdown = null;

    #[ORM\Column(type: 'string', length: 32)]
    private string $status = 'calculated';

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $calculatedAt;

    public function __construct(Employee $employee, PayrollPeriod $period)
    {
        $this->employee = $employee;
        $this->period = $period;
        $this->calculatedAt = new \DateTimeImmutable();
    }

    public function getEmployee(): Employee
    {
        return $this->employee;
    }

    public function getPeriod(): PayrollPeriod
    {
        return $this->period;
    }

    public function getGross(): float
    {
        return (float) $this->gross;
    }

    public function getTotalDeductions(): float
    {
        return (float) $this->totalDeductions;
    }

    public function getNet(): float
    {
        return (float) $this->net;
    }

    /**
     * @return array<int,array{lower:float,upper:float|null,rate:float,tax:float,base:float}>|null
     */
    public function getTaxBreakdown(): ?array
    {
        return $this->taxBreakdown;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCalculatedAt(): \DateTimeInterface
    {
        return $this->calculatedAt;
    }

    /**
     * @param array<int,array{lower:float,upper:float|null,rate:float,tax:float,base:float}> $breakdown
     */
    public function setTaxBreakdown(array $breakdown): void
    {
        $this->taxBreakdown = $breakdown;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}
