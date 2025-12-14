<?php

namespace App\Controller\Payroll\Api;

use App\Entity\PayrollAccrual;

class PayrollAccrualController extends BaseCrudController
{
    protected function getEntityClass(): string
    {
        return PayrollAccrual::class;
    }

    protected function createEntity(array $data): PayrollAccrual
    {
        $accrual = new PayrollAccrual();
        $accrual->setType($data['type'] ?? '');
        $accrual->setAmount($data['amount'] ?? 0);
        $accrual->setDescription($data['description'] ?? '');

        return $accrual;
    }

    protected function updateEntity($entity, array $data): void
    {
        if (isset($data['type'])) {
            $entity->setType($data['type']);
        }
        if (isset($data['amount'])) {
            $entity->setAmount($data['amount']);
        }
        if (isset($data['description'])) {
            $entity->setDescription($data['description']);
        }
    }
}
