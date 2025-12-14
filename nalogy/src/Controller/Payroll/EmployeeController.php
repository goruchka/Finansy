<?php

namespace App\Controller\Payroll;

use App\Payroll\Entity\Employee;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/payroll/employees')]
class EmployeeController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('', name: 'payroll_employee_list', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $repo = $this->em->getRepository(Employee::class);
        $items = $repo->findAll();

        $data = array_map(fn (Employee $e) => [
            'id' => $e->getId(),
            'fullName' => $e->getFullName(),
            'iin' => $e->getIin(),
            'bankAccount' => $e->getBankAccount(),
            'employmentType' => $e->getEmploymentType(),
        ], $items);

        return new JsonResponse($data);
    }

    #[Route('/{id}', name: 'payroll_employee_get', methods: ['GET'])]
    public function get(int $id): JsonResponse
    {
        $repo = $this->em->getRepository(Employee::class);
        $e = $repo->find($id);
        if (!$e) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        return new JsonResponse([
            'id' => $e->getId(),
            'fullName' => $e->getFullName(),
            'iin' => $e->getIin(),
            'bankAccount' => $e->getBankAccount(),
            'employmentType' => $e->getEmploymentType(),
        ]);
    }

    #[Route('', name: 'payroll_employee_create', methods: ['POST'])]
    public function create(Request $req): JsonResponse
    {
        $data = json_decode($req->getContent(), true);
        if (!$data || !isset($data['fullName'], $data['iin'], $data['employmentType'])) {
            return new JsonResponse(['error' => 'Invalid payload'], 400);
        }

        $employee = new Employee($data['fullName'], $data['iin'], $data['employmentType']);
        if (isset($data['bankAccount'])) {
            $employee->setBankAccount($data['bankAccount']);
        }
        if (isset($data['baseSalary'])) {
            $employee->setBaseSalary((string) $data['baseSalary']);
        }

        $this->em->persist($employee);
        $this->em->flush();

        return new JsonResponse(['id' => $employee->getId()], 201);
    }

    #[Route('/{id}', name: 'payroll_employee_update', methods: ['PUT', 'PATCH'])]
    public function update(int $id, Request $req): JsonResponse
    {
        $repo = $this->em->getRepository(Employee::class);
        $e = $repo->find($id);
        if (!$e) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        $data = json_decode($req->getContent(), true);
        if (!$data) {
            return new JsonResponse(['error' => 'Invalid payload'], 400);
        }

        if (isset($data['fullName'])) {
            $e->setFullName($data['fullName']);
        }
        if (isset($data['bankAccount'])) {
            $e->setBankAccount($data['bankAccount']);
        }
        if (isset($data['employmentType'])) {
            $e->setEmploymentType($data['employmentType']);
        }
        if (array_key_exists('baseSalary', $data)) {
            $e->setBaseSalary(null !== $data['baseSalary'] ? (string) $data['baseSalary'] : null);
        }

        $this->em->flush();

        return new JsonResponse(['ok' => true]);
    }

    #[Route('/{id}', name: 'payroll_employee_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $repo = $this->em->getRepository(Employee::class);
        $e = $repo->find($id);
        if (!$e) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        $this->em->remove($e);
        $this->em->flush();

        return new JsonResponse(['ok' => true]);
    }
}
