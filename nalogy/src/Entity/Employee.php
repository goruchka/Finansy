<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
class Employee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    /** @phpstan-ignore-next-line */
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $FIO = null;

    #[ORM\Column(length: 50)]
    private ?string $INN = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $bank_account = null;

    #[ORM\Column(length: 50)]
    private ?string $type_of_employment = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFIO(): ?string
    {
        return $this->FIO;
    }

    public function setFIO(string $FIO): static
    {
        $this->FIO = $FIO;

        return $this;
    }

    public function getINN(): ?string
    {
        return $this->INN;
    }

    public function setINN(string $INN): static
    {
        $this->INN = $INN;

        return $this;
    }

    public function getTypeOfEmployment(): ?string
    {
        return $this->type_of_employment;
    }

    public function setTypeOfEmployment(string $type_of_employment): static
    {
        $this->type_of_employment = $type_of_employment;

        return $this;
    }

    // Backwards-compatible helpers expected by payroll code
    public function getFullName(): ?string
    {
        return $this->FIO;
    }

    public function setFullName(string $fullName): static
    {
        $this->FIO = $fullName;

        return $this;
    }

    public function getIin(): ?string
    {
        return $this->INN;
    }

    public function setIin(string $iin): static
    {
        $this->INN = $iin;

        return $this;
    }

    public function getBankAccount(): ?string
    {
        return $this->bank_account;
    }

    public function setBankAccount(?string $bankAccount): static
    {
        $this->bank_account = $bankAccount;

        return $this;
    }

    public function getEmploymentType(): ?string
    {
        return $this->type_of_employment;
    }

    public function setEmploymentType(string $employmentType): static
    {
        $this->type_of_employment = $employmentType;

        return $this;
    }
}
