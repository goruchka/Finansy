<?php

namespace App\MessageHandler;

use App\Message\GeneratePayrollPdfMessage;
use App\Service\PayrollPdfGeneratorService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Handler\MessageHandlerInterface;

class GeneratePayrollPdfMessageHandler implements MessageHandlerInterface
{
    private PayrollPdfGeneratorService $pdfGenerator;
    private EntityManagerInterface $entityManager;

    public function __construct(PayrollPdfGeneratorService $pdfGenerator, EntityManagerInterface $entityManager)
    {
        $this->pdfGenerator = $pdfGenerator;
        $this->entityManager = $entityManager;
    }

    public function __invoke(GeneratePayrollPdfMessage $message): void
    {
        $payslipId = $message->getPayslipId();
        $payslip = $this->entityManager->getRepository('App\\Entity\\PayrollPayslip')->find($payslipId);

        if (!$payslip) {
            throw new \RuntimeException("Payslip with ID $payslipId not found.");
        }

        $this->pdfGenerator->generatePdf($payslip);
    }
}