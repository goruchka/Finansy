<?php

namespace App\Payroll\Service;

use App\Payroll\Entity\PayrollPeriod;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class PayrollWorkflowService
{
    private EntityManagerInterface $em;
    private ?LoggerInterface $logger;

    public function __construct(EntityManagerInterface $em, ?LoggerInterface $logger = null)
    {
        $this->em = $em;
        $this->logger = $logger;
    }

    /**
     * Approve a payroll period (draft -> approved).
     *
     * @throws \RuntimeException
     */
    public function approvePeriod(PayrollPeriod $period): void
    {
        if ('draft' !== $period->getStatus()) {
            throw new \RuntimeException('Only draft periods can be approved');
        }

        $period->setStatus('approved');
        $this->em->flush();

        if ($this->logger) {
            $this->logger->info(sprintf('Payroll period %s approved', $period->getId() ?? 'n/a'));
        }
    }

    /**
     * Conduct a payroll period (approved -> completed).
     *
     * @throws \RuntimeException
     */
    public function conductPeriod(PayrollPeriod $period): void
    {
        if ('approved' !== $period->getStatus()) {
            throw new \RuntimeException('Only approved periods can be conducted');
        }

        $period->setStatus('completed');
        $this->em->flush();

        if ($this->logger) {
            $this->logger->info(sprintf('Payroll period %s conducted', $period->getId() ?? 'n/a'));
        }
    }
}
