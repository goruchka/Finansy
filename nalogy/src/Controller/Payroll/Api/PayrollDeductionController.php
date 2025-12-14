<?php

namespace App\Controller\Payroll\Api;

use App\Entity\PayrollDeduction;

class PayrollDeductionController extends BaseCrudController
{
    protected function getEntityClass(): string
    {
        return PayrollDeduction::class;
    }

    protected function createEntity(array $data): PayrollDeduction
    {
        $deduction = new PayrollDeduction();
        $deduction->setType($data['type'] ?? '');
        $deduction->setAmount($data['amount'] ?? 0);
        $deduction->setReason($data['reason'] ?? '');

        return $deduction;
    }

    protected function updateEntity($entity, array $data): void
    {
        if (isset($data['type'])) {
            $entity->setType($data['type']);
        }
        if (isset($data['amount'])) {
            $entity->setAmount($data['amount']);
        }
        if (isset($data['reason'])) {
            $entity->setReason($data['reason']);
        }
    }
}
