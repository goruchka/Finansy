<?php

namespace App\Repository;

use App\Entity\PayrollDeduction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PayrollDeduction>
 */
class PayrollDeductionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PayrollDeduction::class);
    }

    public function save(PayrollDeduction $payrollDeduction, bool $flush = false): void
    {
        $this->_em->persist($payrollDeduction);
        if ($flush) {
            $this->_em->flush();
        }
    }

    public function remove(PayrollDeduction $payrollDeduction, bool $flush = false): void
    {
        $this->_em->remove($payrollDeduction);
        if ($flush) {
            $this->_em->flush();
        }
    }
}
