<?php

namespace App\Controller\Payroll;

use App\Entity\PayrollPeriod;
use App\Repository\PayrollPeriodRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/payroll/period", name="payroll_period_")
 */
class PayrollPeriodController extends AbstractController
{
    private PayrollPeriodRepository $repository;

    public function __construct(PayrollPeriodRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @Route("/", name="list", methods={"GET"})
     */
    public function list(): Response
    {
        $periods = $this->repository->findAll();

        return $this->json($periods);
    }

    /**
     * @Route("/create", name="create", methods={"POST"})
     */
    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $period = new PayrollPeriod();
        $period->setStartDate(new \DateTime($data['start_date']))
               ->setEndDate(new \DateTime($data['end_date']))
               ->setStatus($data['status'])
               ->setCreatedAt(new \DateTime());

        $this->repository->save($period, true);

        return $this->json($period, Response::HTTP_CREATED);
    }

    /**
     * @Route("/update/{id}", name="update", methods={"PUT"})
     */
    public function update(Request $request, int $id): Response
    {
        $data = json_decode($request->getContent(), true);
        $period = $this->repository->find($id);

        if (!$period) {
            return $this->json(['error' => 'Payroll period not found'], Response::HTTP_NOT_FOUND);
        }

        $period->setStartDate(new \DateTime($data['start_date']))
               ->setEndDate(new \DateTime($data['end_date']))
               ->setStatus($data['status']);

        $this->repository->save($period, true);

        return $this->json($period);
    }

    /**
     * @Route("/delete/{id}", name="delete", methods={"DELETE"})
     */
    public function delete(int $id): Response
    {
        $period = $this->repository->find($id);

        if (!$period) {
            return $this->json(['error' => 'Payroll period not found'], Response::HTTP_NOT_FOUND);
        }

        $this->repository->remove($period, true);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
