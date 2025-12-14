<?php

namespace App\Controller\Payroll;

use App\Payroll\Entity\PayrollPeriod;
use App\Payroll\Service\PayrollWorkflowService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/payroll/periods')]
class WorkflowController extends AbstractController
{
    private EntityManagerInterface $em;
    private PayrollWorkflowService $workflow;

    public function __construct(EntityManagerInterface $em, PayrollWorkflowService $workflow)
    {
        $this->em = $em;
        $this->workflow = $workflow;
    }

    #[Route('/{id}/approve', name: 'payroll_period_approve', methods: ['POST'])]
    public function approve(int $id, Request $request): JsonResponse
    {
        $repo = $this->em->getRepository(PayrollPeriod::class);
        $p = $repo->find($id);
        if (!$p) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        // CSRF protection for UI actions
        $token = $request->request->get('_token');
        if (!is_string($token)) {
            $token = null;
        }
        if (!$this->isCsrfTokenValid('approve-period'.$id, $token)) {
            return new JsonResponse(['error' => 'Invalid CSRF token'], 400);
        }

        try {
            $this->workflow->approvePeriod($p);
        } catch (\Throwable $e) {
            return new JsonResponse(['error' => $e->getMessage()], 400);
        }

        return new JsonResponse(['ok' => true]);
    }

    #[Route('/{id}/conduct', name: 'payroll_period_conduct', methods: ['POST'])]
    public function conduct(int $id, Request $request): JsonResponse
    {
        $repo = $this->em->getRepository(PayrollPeriod::class);
        $p = $repo->find($id);
        if (!$p) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        $token = $request->request->get('_token');
        if (!is_string($token)) {
            $token = null;
        }
        if (!$this->isCsrfTokenValid('conduct-period'.$id, $token)) {
            return new JsonResponse(['error' => 'Invalid CSRF token'], 400);
        }

        try {
            $this->workflow->conductPeriod($p);
        } catch (\Throwable $e) {
            return new JsonResponse(['error' => $e->getMessage()], 400);
        }

        return new JsonResponse(['ok' => true]);
    }
}
