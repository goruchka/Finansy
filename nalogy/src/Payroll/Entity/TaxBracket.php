<?php

namespace App\Payroll\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'payroll_tax_bracket')]
class TaxBracket
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    /** @phpstan-ignore-next-line */
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TaxRule::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private TaxRule $taxRule;

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $lowerBound;

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2, nullable: true)]
    private ?string $upperBound = null;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2)]
    private string $rate;

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2, nullable: true)]
    private ?string $fixedAmount = null;

    public function __construct(TaxRule $taxRule, string $lowerBound, string $rate)
    {
        $this->taxRule = $taxRule;
        $this->lowerBound = $lowerBound;
        $this->rate = $rate;
    }

    public function getLowerBound(): string
    {
        return $this->lowerBound;
    }

    public function getUpperBound(): ?string
    {
        return $this->upperBound;
    }

    public function getRate(): string
    {
        return $this->rate;
    }

    public function getFixedAmount(): ?string
    {
        return $this->fixedAmount;
    }

    public function setTaxRule(TaxRule $rule): void
    {
        $this->taxRule = $rule;
    }

    public function setLowerBound(string $v): void
    {
        $this->lowerBound = $v;
    }

    public function setRate(string $r): void
    {
        $this->rate = $r;
    }

    public function setUpperBound(?string $upper): void
    {
        $this->upperBound = $upper;
    }

    public function setFixedAmount(?string $fixed): void
    {
        $this->fixedAmount = $fixed;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTaxRule(): TaxRule
    {
        return $this->taxRule;
    }
}
