<?php

namespace App\Controller\Payroll;

use App\Entity\PayrollAccrual;
use App\Repository\PayrollAccrualRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/payroll/accrual", name="payroll_accrual_")
 */
class PayrollAccrualController extends AbstractController
{
    private PayrollAccrualRepository $repository;

    public function __construct(PayrollAccrualRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @Route("/", name="list", methods={"GET"})
     */
    public function list(): Response
    {
        $accruals = $this->repository->findAll();

        return $this->json($accruals);
    }

    /**
     * @Route("/create", name="create", methods={"POST"})
     */
    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $accrual = new PayrollAccrual();
        $accrual->setEmployee($data['employee'])
                ->setPeriod($data['period'])
                ->setType($data['type'])
                ->setAmount($data['amount'])
                ->setQuantity($data['quantity'] ?? null)
                ->setIsProrated($data['is_prorated'])
                ->setNote($data['note'] ?? null)
                ->setCreatedAt(new \DateTime());

        $this->repository->save($accrual, true);

        return $this->json($accrual, Response::HTTP_CREATED);
    }

    /**
     * @Route("/update/{id}", name="update", methods={"PUT"})
     */
    public function update(Request $request, int $id): Response
    {
        $data = json_decode($request->getContent(), true);
        $accrual = $this->repository->find($id);

        if (!$accrual) {
            return $this->json(['error' => 'Payroll accrual not found'], Response::HTTP_NOT_FOUND);
        }

        $accrual->setType($data['type'])
                ->setAmount($data['amount'])
                ->setQuantity($data['quantity'] ?? null)
                ->setIsProrated($data['is_prorated'])
                ->setNote($data['note'] ?? null);

        $this->repository->save($accrual, true);

        return $this->json($accrual);
    }

    /**
     * @Route("/delete/{id}", name="delete", methods={"DELETE"})
     */
    public function delete(int $id): Response
    {
        $accrual = $this->repository->find($id);

        if (!$accrual) {
            return $this->json(['error' => 'Payroll accrual not found'], Response::HTTP_NOT_FOUND);
        }

        $this->repository->remove($accrual, true);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
