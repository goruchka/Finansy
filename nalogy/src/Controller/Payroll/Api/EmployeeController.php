<?php

namespace App\Controller\Payroll\Api;

use App\Entity\Employee;

class EmployeeController extends BaseCrudController
{
    protected function getEntityClass(): string
    {
        return Employee::class;
    }

    protected function createEntity(array $data): Employee
    {
        $employee = new Employee();
        $employee->setName($data['name'] ?? '');
        $employee->setPosition($data['position'] ?? '');
        $employee->setSalary($data['salary'] ?? 0);

        return $employee;
    }

    protected function updateEntity($entity, array $data): void
    {
        if (isset($data['name'])) {
            $entity->setName($data['name']);
        }
        if (isset($data['position'])) {
            $entity->setPosition($data['position']);
        }
        if (isset($data['salary'])) {
            $entity->setSalary($data['salary']);
        }
    }
}
