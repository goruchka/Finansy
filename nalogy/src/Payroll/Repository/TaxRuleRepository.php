<?php

namespace App\Payroll\Repository;

use App\Payroll\Entity\TaxRule;
use Doctrine\ORM\EntityManagerInterface;

class TaxRuleRepository
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * Find active TaxRule for a given date (or now).
     */
    public function findActiveForDate(?\DateTimeInterface $date = null): ?TaxRule
    {
        $date = $date ?? new \DateTimeImmutable();

        $qb = $this->em->createQueryBuilder()
            ->select('tr')
            ->from(TaxRule::class, 'tr')
            ->where('tr.effectiveFrom <= :d')
            ->andWhere('(tr.effectiveTo IS NULL OR tr.effectiveTo >= :d)')
            ->setParameter('d', $date->format('Y-m-d'))
            ->orderBy('tr.effectiveFrom', 'DESC')
            ->setMaxResults(1);

        return $qb->getQuery()->getOneOrNullResult();
    }
}
