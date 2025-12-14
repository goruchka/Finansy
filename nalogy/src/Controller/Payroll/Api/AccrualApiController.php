<?php

namespace App\Controller\Payroll\Api;

use App\Entity\Employee;
use App\Payroll\Entity\Accrual;
use App\Payroll\Entity\PayrollPeriod;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * @Route("/api/payroll/accruals")
 */
class AccrualApiController extends AbstractController
{
    private EntityManagerInterface $em;
    private ValidatorInterface $validator;

    public function __construct(EntityManagerInterface $em, ValidatorInterface $validator)
    {
        $this->em = $em;
        $this->validator = $validator;
    }

    /** @Route("", methods={"GET"}) */
    public function list(): JsonResponse
    {
        $items = $this->em->getRepository(Accrual::class)->findBy([], ['id' => 'DESC']);
        $out = array_map(function (Accrual $a) {
            return [
                'id' => $a->getId(),
                'employee_id' => $a->getEmployee()?->getId(),
                'employee_name' => $a->getEmployee()?->getFullName(),
                'period_id' => $a->getPeriod()?->getId(),
                'amount' => (float) $a->getAmount(),
                'description' => $a->getDescription(),
            ];
        }, $items);

        return new JsonResponse($out);
    }

    /** @Route("/{id}", methods={"GET"}) */
    public function get(Accrual $accrual): JsonResponse
    {
        return new JsonResponse([
            'id' => $accrual->getId(),
            'employee_id' => $accrual->getEmployee()?->getId(),
            'employee_name' => $accrual->getEmployee()?->getFullName(),
            'period_id' => $accrual->getPeriod()?->getId(),
            'amount' => (float) $accrual->getAmount(),
            'description' => $accrual->getDescription(),
        ]);
    }

    /** @Route("", methods={"POST"}) */
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $employee = isset($data['employee_id']) ? $this->em->getRepository(Employee::class)->find($data['employee_id']) : null;
        $period = isset($data['period_id']) ? $this->em->getRepository(PayrollPeriod::class)->find($data['period_id']) : null;

        $accrual = new Accrual();
        if ($employee) {
            $accrual->setEmployee($employee);
        }
        if ($period) {
            $accrual->setPeriod($period);
        }
        $accrual->setAmount($data['amount'] ?? 0);
        $accrual->setDescription($data['description'] ?? null);

        $errors = $this->validator->validate($accrual);
        if (count($errors) > 0) {
            $errs = [];
            foreach ($errors as $e) {
                $errs[] = $e->getPropertyPath().': '.$e->getMessage();
            }

            return new JsonResponse(['errors' => $errs], 400);
        }

        $this->em->persist($accrual);
        $this->em->flush();

        return new JsonResponse(['id' => $accrual->getId()], 201);
    }

    /** @Route("/{id}", methods={"PUT", "PATCH"}) */
    public function update(Accrual $accrual, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if (array_key_exists('employee_id', $data)) {
            $employee = $this->em->getRepository(Employee::class)->find($data['employee_id']);
            $accrual->setEmployee($employee);
        }
        if (array_key_exists('period_id', $data)) {
            $period = $this->em->getRepository(PayrollPeriod::class)->find($data['period_id']);
            $accrual->setPeriod($period);
        }
        if (array_key_exists('amount', $data)) {
            $accrual->setAmount($data['amount']);
        }
        if (array_key_exists('description', $data)) {
            $accrual->setDescription($data['description']);
        }

        $errors = $this->validator->validate($accrual);
        if (count($errors) > 0) {
            $errs = [];
            foreach ($errors as $e) {
                $errs[] = $e->getPropertyPath().': '.$e->getMessage();
            }

            return new JsonResponse(['errors' => $errs], 400);
        }

        $this->em->flush();

        return new JsonResponse(['ok' => true]);
    }

    /** @Route("/{id}", methods={"DELETE"}) */
    public function delete(Accrual $accrual): JsonResponse
    {
        $this->em->remove($accrual);
        $this->em->flush();

        return new JsonResponse(null, 204);
    }
}
