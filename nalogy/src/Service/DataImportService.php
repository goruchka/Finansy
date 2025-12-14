<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use App\Payroll\Entity\TaxRule;
use App\Payroll\Entity\TaxBracket;

class DataImportService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function importTaxRules(string $filePath): void
    {
        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw new \RuntimeException('Unable to open the file for reading.');
        }

        // Skip the header row
        fgetcsv($handle);

        while (($data = fgetcsv($handle)) !== false) {
            [$id, $name, $effectiveFrom, $effectiveTo, $type] = $data;

            $taxRule = new TaxRule($name, new \DateTimeImmutable($effectiveFrom));

            if (!empty($effectiveTo)) {
                $taxRule->setEffectiveTo(new \DateTimeImmutable($effectiveTo));
            }

            $taxRule->setType($type);

            // Example: Add a default tax bracket
            $taxBracket = new TaxBracket($taxRule, '0.00', '10.0');
            $taxRule->addTaxBracket($taxBracket);

            $this->entityManager->persist($taxRule);
        }

        fclose($handle);
        $this->entityManager->flush();
    }
}