<?php

namespace App\Payroll\Entity;

use App\Entity\Employee;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'payroll_deduction')]
class Deduction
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

    #[ORM\Column(type: 'string', length: 64)]
    private string $type;

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $amount;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $note = null;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $createdAt;

    public function __construct(?Employee $employee = null, ?PayrollPeriod $period = null, ?string $type = null, ?string $amount = null)
    {
        if (null !== $employee) {
            $this->employee = $employee;
        }
        if (null !== $period) {
            $this->period = $period;
        }
        if (null !== $type) {
            $this->type = $type;
        }
        if (null !== $amount) {
            $this->amount = $amount;
        }
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmployee(): ?Employee
    {
        return $this->employee ?? null;
    }

    public function setEmployee(?Employee $employee): void
    {
        $this->employee = $employee;
    }

    public function getPeriod(): ?PayrollPeriod
    {
        return $this->period ?? null;
    }

    public function setPeriod(?PayrollPeriod $period): void
    {
        $this->period = $period;
    }

    public function getAmount(): float
    {
        return (float) $this->amount;
    }

    public function setAmount(float|int|string $amount): void
    {
        $this->amount = (string) $amount;
    }

    public function getDescription(): ?string
    {
        return $this->note ?? null;
    }

    public function setDescription(?string $note): void
    {
        $this->note = $note;
    }

    public function getType(): ?string
    {
        return $this->type ?? null;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }
}
