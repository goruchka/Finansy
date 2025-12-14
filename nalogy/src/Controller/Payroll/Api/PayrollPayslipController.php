<?php

namespace App\Controller\Payroll\Api;

use App\Entity\PayrollPayslip;
use App\Message\GeneratePayrollPdfMessage;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

class PayrollPayslipController extends BaseCrudController
{
    private MessageBusInterface $messageBus;

    public function __construct(MessageBusInterface $messageBus)
    {
        $this->messageBus = $messageBus;
    }

    protected function getEntityClass(): string
    {
        return PayrollPayslip::class;
    }

    protected function createEntity(array $data): PayrollPayslip
    {
        $payslip = new PayrollPayslip();
        $payslip->setEmployee($data['employee'] ?? null);
        $payslip->setPeriod($data['period'] ?? '');
        $payslip->setTotal($data['total'] ?? 0);

        return $payslip;
    }

    protected function updateEntity($entity, array $data): void
    {
        if (isset($data['employee'])) {
            $entity->setEmployee($data['employee']);
        }
        if (isset($data['period'])) {
            $entity->setPeriod($data['period']);
        }
        if (isset($data['total'])) {
            $entity->setTotal($data['total']);
        }
    }

    /**
     * @Route("/{id}/generate-pdf", methods={"POST"})
     */
    public function generatePdf(int $id): JsonResponse
    {
        $payslip = $this->em->getRepository(PayrollPayslip::class)->find($id);

        if (!$payslip) {
            return new JsonResponse(['error' => 'Payslip not found'], 404);
        }

        $this->messageBus->dispatch(new GeneratePayrollPdfMessage($id));

        return new JsonResponse(['status' => 'PDF generation queued'], 202);
    }
}
