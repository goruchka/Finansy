<?php

namespace App\Controller\Payroll;

use App\Entity\PayrollDeduction;
use App\Repository\PayrollDeductionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/payroll/deduction", name="payroll_deduction_")
 */
class PayrollDeductionController extends AbstractController
{
    private PayrollDeductionRepository $repository;

    public function __construct(PayrollDeductionRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @Route("/", name="list", methods={"GET"})
     */
    public function list(): Response
    {
        $deductions = $this->repository->findAll();

        return $this->json($deductions);
    }

    /**
     * @Route("/create", name="create", methods={"POST"})
     */
    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $deduction = new PayrollDeduction();
        $deduction->setEmployee($data['employee'])
                  ->setPeriod($data['period'])
                  ->setType($data['type'])
                  ->setAmount($data['amount'])
                  ->setNote($data['note'] ?? null)
                  ->setCreatedAt(new \DateTime());

        $this->repository->save($deduction, true);

        return $this->json($deduction, Response::HTTP_CREATED);
    }

    /**
     * @Route("/update/{id}", name="update", methods={"PUT"})
     */
    public function update(Request $request, int $id): Response
    {
        $data = json_decode($request->getContent(), true);
        $deduction = $this->repository->find($id);

        if (!$deduction) {
            return $this->json(['error' => 'Payroll deduction not found'], Response::HTTP_NOT_FOUND);
        }

        $deduction->setType($data['type'])
                  ->setAmount($data['amount'])
                  ->setNote($data['note'] ?? null);

        $this->repository->save($deduction, true);

        return $this->json($deduction);
    }

    /**
     * @Route("/delete/{id}", name="delete", methods={"DELETE"})
     */
    public function delete(int $id): Response
    {
        $deduction = $this->repository->find($id);

        if (!$deduction) {
            return $this->json(['error' => 'Payroll deduction not found'], Response::HTTP_NOT_FOUND);
        }

        $this->repository->remove($deduction, true);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
