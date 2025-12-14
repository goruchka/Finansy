<?php

namespace App\Repository;

use App\Entity\PayrollAccrual;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PayrollAccrual>
 */
class PayrollAccrualRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PayrollAccrual::class);
    }

    public function save(PayrollAccrual $payrollAccrual, bool $flush = false): void
    {
        $this->_em->persist($payrollAccrual);
        if ($flush) {
            $this->_em->flush();
        }
    }

    public function remove(PayrollAccrual $payrollAccrual, bool $flush = false): void
    {
        $this->_em->remove($payrollAccrual);
        if ($flush) {
            $this->_em->flush();
        }
    }
}
