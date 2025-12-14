<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 *
 * @ORM\Table(name="payroll_accrual")
 */
class PayrollAccrual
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
     * @ORM\Column(type="string", length=64)
     */
    private string $type;

    /**
     * @ORM\Column(type="decimal", precision=14, scale=2)
     */
    private float $amount;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private ?float $quantity = null;

    /**
     * @ORM\Column(type="boolean")
     */
    private bool $isProrated;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private ?string $note = null;

    /**
     * @ORM\Column(type="datetime")
     */
    private \DateTimeInterface $createdAt;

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

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function getQuantity(): ?float
    {
        return $this->quantity;
    }

    public function setQuantity(?float $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function isProrated(): bool
    {
        return $this->isProrated;
    }

    public function setIsProrated(bool $isProrated): self
    {
        $this->isProrated = $isProrated;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): self
    {
        $this->note = $note;

        return $this;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
