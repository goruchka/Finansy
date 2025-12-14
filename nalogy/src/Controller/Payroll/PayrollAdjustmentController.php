<?php

namespace App\Controller\Payroll;

use App\Entity\PayrollAdjustment;
use App\Repository\PayrollAdjustmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/payroll/adjustment", name="payroll_adjustment_")
 */
class PayrollAdjustmentController extends AbstractController
{
    private PayrollAdjustmentRepository $repository;

    public function __construct(PayrollAdjustmentRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @Route("/", name="list", methods={"GET"})
     */
    public function list(): Response
    {
        $adjustments = $this->repository->findAll();

        return $this->json($adjustments);
    }

    /**
     * @Route("/create", name="create", methods={"POST"})
     */
    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $adjustment = new PayrollAdjustment();
        $adjustment->setEmployee($data['employee'])
                   ->setDescription($data['description'])
                   ->setAmount($data['amount'])
                   ->setCreatedAt(new \DateTime());

        $this->repository->save($adjustment, true);

        return $this->json($adjustment, Response::HTTP_CREATED);
    }

    /**
     * @Route("/update/{id}", name="update", methods={"PUT"})
     */
    public function update(Request $request, int $id): Response
    {
        $data = json_decode($request->getContent(), true);
        $adjustment = $this->repository->find($id);

        if (!$adjustment) {
            return $this->json(['error' => 'Payroll adjustment not found'], Response::HTTP_NOT_FOUND);
        }

        $adjustment->setDescription($data['description'])
                   ->setAmount($data['amount']);

        $this->repository->save($adjustment, true);

        return $this->json($adjustment);
    }

    /**
     * @Route("/delete/{id}", name="delete", methods={"DELETE"})
     */
    public function delete(int $id): Response
    {
        $adjustment = $this->repository->find($id);

        if (!$adjustment) {
            return $this->json(['error' => 'Payroll adjustment not found'], Response::HTTP_NOT_FOUND);
        }

        $this->repository->remove($adjustment, true);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
