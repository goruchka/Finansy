<?php

namespace App\Payroll\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
#[ORM\Table(name: 'payroll_employee')]
class Employee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    /** @phpstan-ignore-next-line */
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank(message: 'Full name is required')]
    private string $fullName;

    #[ORM\Column(type: 'string', length: 20, unique: true)]
    #[Assert\NotBlank(message: 'IIN is required')]
    #[Assert\Length(min: 5, max: 20)]
    private string $iin;

    #[ORM\Column(type: 'string', length: 64, nullable: true)]
    private ?string $bankAccount = null;

    #[ORM\Column(type: 'string', length: 32)]
    #[Assert\Choice(choices: ['full_time', 'part_time', 'contract'], message: 'Choose a valid employment type')]
    private string $employmentType;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $hiredAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $firedAt = null;

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2, nullable: true)]
    private ?string $baseSalary = null;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $updatedAt;

    public function __construct(string $fullName, string $iin, string $employmentType)
    {
        $this->fullName = $fullName;
        $this->iin = $iin;
        $this->employmentType = $employmentType;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
        $this->hiredAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): void
    {
        $this->fullName = $fullName;
        $this->touch();
    }

    public function getIin(): string
    {
        return $this->iin;
    }

    public function getBankAccount(): ?string
    {
        return $this->bankAccount;
    }

    public function setBankAccount(?string $bankAccount): void
    {
        $this->bankAccount = $bankAccount;
        $this->touch();
    }

    public function getEmploymentType(): string
    {
        return $this->employmentType;
    }

    public function setEmploymentType(string $employmentType): void
    {
        $this->employmentType = $employmentType;
        $this->touch();
    }

    public function getHiredAt(): \DateTimeInterface
    {
        return $this->hiredAt;
    }

    public function setFiredAt(?\DateTimeInterface $firedAt): void
    {
        $this->firedAt = $firedAt;
        $this->touch();
    }

    public function getFiredAt(): ?\DateTimeInterface
    {
        return $this->firedAt;
    }

    public function getBaseSalary(): ?string
    {
        return $this->baseSalary;
    }

    public function setBaseSalary(?string $baseSalary): void
    {
        $this->baseSalary = $baseSalary;
        $this->touch();
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeInterface
    {
        return $this->updatedAt;
    }

    private function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
