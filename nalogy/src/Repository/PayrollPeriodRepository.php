<?php

namespace App\Repository;

use App\Entity\PayrollPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PayrollPeriod>
 */
class PayrollPeriodRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PayrollPeriod::class);
    }

    public function save(PayrollPeriod $payrollPeriod, bool $flush = false): void
    {
        $this->_em->persist($payrollPeriod);
        if ($flush) {
            $this->_em->flush();
        }
    }

    public function remove(PayrollPeriod $payrollPeriod, bool $flush = false): void
    {
        $this->_em->remove($payrollPeriod);
        if ($flush) {
            $this->_em->flush();
        }
    }
}
