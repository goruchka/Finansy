<?php

namespace App\Payroll\Workflow;

class PayrollWorkflow
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_COMPLETED = 'completed';

    public function transitionToApproved(): void
    {
        // Заглушка для перехода workflow
    }
}
