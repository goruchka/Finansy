<?php

namespace App\Repository;

use App\Entity\PayrollPayslip;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PayrollPayslip>
 */
class PayrollPayslipRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PayrollPayslip::class);
    }

    public function save(PayrollPayslip $payslip, bool $flush = false): void
    {
        $this->_em->persist($payslip);
        if ($flush) {
            $this->_em->flush();
        }
    }

    public function remove(PayrollPayslip $payslip, bool $flush = false): void
    {
        $this->_em->remove($payslip);
        if ($flush) {
            $this->_em->flush();
        }
    }
}
