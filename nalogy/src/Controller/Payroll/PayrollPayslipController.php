<?php

namespace App\Controller\Payroll;

use App\Entity\PayrollPayslip;
use App\Repository\PayrollPayslipRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/payroll/payslip", name="payroll_payslip_")
 */
class PayrollPayslipController extends AbstractController
{
    private PayrollPayslipRepository $repository;

    public function __construct(PayrollPayslipRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @Route("/", name="list", methods={"GET"})
     */
    public function list(): Response
    {
        $payslips = $this->repository->findAll();

        return $this->json($payslips);
    }

    /**
     * @Route("/create", name="create", methods={"POST"})
     */
    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $payslip = new PayrollPayslip();
        $payslip->setEmployee($data['employee'])
                ->setPdfPath($data['pdf_path'])
                ->setGeneratedAt(new \DateTime());

        $this->repository->save($payslip, true);

        return $this->json($payslip, Response::HTTP_CREATED);
    }

    /**
     * @Route("/update/{id}", name="update", methods={"PUT"})
     */
    public function update(Request $request, int $id): Response
    {
        $data = json_decode($request->getContent(), true);
        $payslip = $this->repository->find($id);

        if (!$payslip) {
            return $this->json(['error' => 'Payroll payslip not found'], Response::HTTP_NOT_FOUND);
        }

        $payslip->setPdfPath($data['pdf_path']);

        $this->repository->save($payslip, true);

        return $this->json($payslip);
    }

    /**
     * @Route("/delete/{id}", name="delete", methods={"DELETE"})
     */
    public function delete(int $id): Response
    {
        $payslip = $this->repository->find($id);

        if (!$payslip) {
            return $this->json(['error' => 'Payroll payslip not found'], Response::HTTP_NOT_FOUND);
        }

        $this->repository->remove($payslip, true);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
