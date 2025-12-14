<?php

namespace App\Payroll\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'payroll_tax_rule')]
class TaxRule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    /** @phpstan-ignore-next-line */
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 128)]
    private string $name;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $effectiveFrom;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $effectiveTo = null;

    #[ORM\Column(type: 'string', length: 32)]
    private string $type = 'progressive';

    /** @var Collection<int, TaxBracket> */
    #[ORM\OneToMany(mappedBy: 'taxRule', targetEntity: TaxBracket::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $taxBrackets;

    public function __construct(string $name, \DateTimeInterface $effectiveFrom)
    {
        $this->name = $name;
        $this->effectiveFrom = $effectiveFrom;
        $this->taxBrackets = new ArrayCollection();
    }

    /**
     * @return iterable|TaxBracket[]
     */
    /**
     * @return Collection<int, TaxBracket>
     */
    public function getTaxBrackets(): Collection
    {
        return $this->taxBrackets;
    }

    public function addTaxBracket(TaxBracket $bracket): void
    {
        $bracket->setTaxRule($this);
        $this->taxBrackets->add($bracket);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getEffectiveFrom(): \DateTimeInterface
    {
        return $this->effectiveFrom;
    }

    public function setEffectiveFrom(\DateTimeInterface $d): void
    {
        $this->effectiveFrom = $d;
    }

    public function getEffectiveTo(): ?\DateTimeInterface
    {
        return $this->effectiveTo;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setEffectiveTo(?\DateTimeInterface $dt): void
    {
        $this->effectiveTo = $dt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}
