<?php

namespace App\Service;

use Psr\Log\LoggerInterface;

class LoggingService
{
    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function logManualAdjustment(string $entity, int $entityId, string $field, $oldValue, $newValue, string $user): void
    {
        $this->logger->info('Manual adjustment made', [
            'entity' => $entity,
            'entity_id' => $entityId,
            'field' => $field,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'user' => $user,
            'timestamp' => (new \DateTime())->format('Y-m-d H:i:s'),
        ]);
    }
}
