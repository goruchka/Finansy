<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\StreamedResponse;

class DataExportService
{
    public function exportTaxRules(array $taxRules): StreamedResponse
    {
        $response = new StreamedResponse(function () use ($taxRules) {
            $handle = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($handle, ['ID', 'Name', 'Effective From', 'Effective To', 'Type']);

            // Add data rows
            foreach ($taxRules as $rule) {
                fputcsv($handle, [
                    $rule->getId(),
                    $rule->getName(),
                    $rule->getEffectiveFrom()->format('Y-m-d'),
                    $rule->getEffectiveTo() ? $rule->getEffectiveTo()->format('Y-m-d') : '',
                    $rule->getType(),
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="tax_rules.csv"');

        return $response;
    }
}