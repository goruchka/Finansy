<?php

namespace App\Controller\Payroll\Api;

use App\Entity\PayrollPeriod;

class PayrollPeriodController extends BaseCrudController
{
    protected function getEntityClass(): string
    {
        return PayrollPeriod::class;
    }

    protected function createEntity(array $data): PayrollPeriod
    {
        $period = new PayrollPeriod();
        $period->setStartDate(new \DateTimeImmutable($data['start_date'] ?? 'now'));
        $period->setEndDate(new \DateTimeImmutable($data['end_date'] ?? 'now'));

        return $period;
    }

    protected function updateEntity($entity, array $data): void
    {
        if (isset($data['start_date'])) {
            $entity->setStartDate(new \DateTimeImmutable($data['start_date']));
        }
        if (isset($data['end_date'])) {
            $entity->setEndDate(new \DateTimeImmutable($data['end_date']));
        }
    }
}
