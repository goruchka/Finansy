<?php

namespace App\Repository;

use App\Entity\PayrollAdjustment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PayrollAdjustment>
 */
class PayrollAdjustmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PayrollAdjustment::class);
    }

    public function save(PayrollAdjustment $adjustment, bool $flush = false): void
    {
        $this->_em->persist($adjustment);
        if ($flush) {
            $this->_em->flush();
        }
    }

    public function remove(PayrollAdjustment $adjustment, bool $flush = false): void
    {
        $this->_em->remove($adjustment);
        if ($flush) {
            $this->_em->flush();
        }
    }
}
