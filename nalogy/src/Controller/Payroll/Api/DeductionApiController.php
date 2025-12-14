<?php

namespace App\Controller\Payroll\Api;

use App\Entity\Employee;
use App\Payroll\Entity\Deduction;
use App\Payroll\Entity\PayrollPeriod;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * @Route("/api/payroll/deductions")
 */
class DeductionApiController extends AbstractController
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
        $items = $this->em->getRepository(Deduction::class)->findBy([], ['id' => 'DESC']);
        $out = array_map(function (Deduction $d) {
            return [
                'id' => $d->getId(),
                'employee_id' => $d->getEmployee()?->getId(),
                'employee_name' => $d->getEmployee()?->getFullName(),
                'period_id' => $d->getPeriod()?->getId(),
                'amount' => (float) $d->getAmount(),
                'description' => $d->getDescription(),
            ];
        }, $items);

        return new JsonResponse($out);
    }

    /** @Route("/{id}", methods={"GET"}) */
    public function get(Deduction $deduction): JsonResponse
    {
        return new JsonResponse([
            'id' => $deduction->getId(),
            'employee_id' => $deduction->getEmployee()?->getId(),
            'employee_name' => $deduction->getEmployee()?->getFullName(),
            'period_id' => $deduction->getPeriod()?->getId(),
            'amount' => (float) $deduction->getAmount(),
            'description' => $deduction->getDescription(),
        ]);
    }

    /** @Route("", methods={"POST"}) */
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $employee = isset($data['employee_id']) ? $this->em->getRepository(Employee::class)->find($data['employee_id']) : null;
        $period = isset($data['period_id']) ? $this->em->getRepository(PayrollPeriod::class)->find($data['period_id']) : null;

        $deduction = new Deduction();
        if ($employee) {
            $deduction->setEmployee($employee);
        }
        if ($period) {
            $deduction->setPeriod($period);
        }
        $deduction->setAmount($data['amount'] ?? 0);
        $deduction->setDescription($data['description'] ?? null);

        $errors = $this->validator->validate($deduction);
        if (count($errors) > 0) {
            $errs = [];
            foreach ($errors as $e) {
                $errs[] = $e->getPropertyPath().': '.$e->getMessage();
            }

            return new JsonResponse(['errors' => $errs], 400);
        }

        $this->em->persist($deduction);
        $this->em->flush();

        return new JsonResponse(['id' => $deduction->getId()], 201);
    }

    /** @Route("/{id}", methods={"PUT", "PATCH"}) */
    public function update(Deduction $deduction, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if (array_key_exists('employee_id', $data)) {
            $employee = $this->em->getRepository(Employee::class)->find($data['employee_id']);
            $deduction->setEmployee($employee);
        }
        if (array_key_exists('period_id', $data)) {
            $period = $this->em->getRepository(PayrollPeriod::class)->find($data['period_id']);
            $deduction->setPeriod($period);
        }
        if (array_key_exists('amount', $data)) {
            $deduction->setAmount($data['amount']);
        }
        if (array_key_exists('description', $data)) {
            $deduction->setDescription($data['description']);
        }

        $errors = $this->validator->validate($deduction);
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
    public function delete(Deduction $deduction): JsonResponse
    {
        $this->em->remove($deduction);
        $this->em->flush();

        return new JsonResponse(null, 204);
    }
}
