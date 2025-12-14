<?php

namespace App\Repository;

use App\Entity\PayrollSalaryCalculation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PayrollSalaryCalculation>
 */
class PayrollSalaryCalculationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PayrollSalaryCalculation::class);
    }

    public function save(PayrollSalaryCalculation $calculation, bool $flush = false): void
    {
        $this->_em->persist($calculation);
        if ($flush) {
            $this->_em->flush();
        }
    }

    public function remove(PayrollSalaryCalculation $calculation, bool $flush = false): void
    {
        $this->_em->remove($calculation);
        if ($flush) {
            $this->_em->flush();
        }
    }
}
