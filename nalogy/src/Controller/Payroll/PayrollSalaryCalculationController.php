<?php

namespace App\Controller\Payroll;

use App\Entity\PayrollSalaryCalculation;
use App\Repository\PayrollSalaryCalculationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/payroll/salary-calculation", name="payroll_salary_calculation_")
 */
class PayrollSalaryCalculationController extends AbstractController
{
    private PayrollSalaryCalculationRepository $repository;

    public function __construct(PayrollSalaryCalculationRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @Route("/", name="list", methods={"GET"})
     */
    public function list(): Response
    {
        $calculations = $this->repository->findAll();

        return $this->json($calculations);
    }

    /**
     * @Route("/create", name="create", methods={"POST"})
     */
    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $calculation = new PayrollSalaryCalculation();
        $calculation->setEmployee($data['employee'])
                    ->setPeriod($data['period'])
                    ->setGross($data['gross'])
                    ->setTotalDeductions($data['total_deductions'])
                    ->setNet($data['net'])
                    ->setTaxBreakdown($data['tax_breakdown'] ?? null)
                    ->setStatus($data['status'])
                    ->setCalculatedAt(new \DateTime());

        $this->repository->save($calculation, true);

        return $this->json($calculation, Response::HTTP_CREATED);
    }

    /**
     * @Route("/update/{id}", name="update", methods={"PUT"})
     */
    public function update(Request $request, int $id): Response
    {
        $data = json_decode($request->getContent(), true);
        $calculation = $this->repository->find($id);

        if (!$calculation) {
            return $this->json(['error' => 'Payroll salary calculation not found'], Response::HTTP_NOT_FOUND);
        }

        $calculation->setGross($data['gross'])
                    ->setTotalDeductions($data['total_deductions'])
                    ->setNet($data['net'])
                    ->setTaxBreakdown($data['tax_breakdown'] ?? null)
                    ->setStatus($data['status']);

        $this->repository->save($calculation, true);

        return $this->json($calculation);
    }

    /**
     * @Route("/delete/{id}", name="delete", methods={"DELETE"})
     */
    public function delete(int $id): Response
    {
        $calculation = $this->repository->find($id);

        if (!$calculation) {
            return $this->json(['error' => 'Payroll salary calculation not found'], Response::HTTP_NOT_FOUND);
        }

        $this->repository->remove($calculation, true);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
