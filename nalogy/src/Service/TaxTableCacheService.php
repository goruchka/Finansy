<?php

namespace App\Service;

use App\Entity\TaxRule;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Cache\CacheItemPoolInterface;

class TaxTableCacheService
{
    private CacheItemPoolInterface $cache;
    private EntityManagerInterface $entityManager;

    public function __construct(CacheItemPoolInterface $cache, EntityManagerInterface $entityManager)
    {
        $this->cache = $cache;
        $this->entityManager = $entityManager;
    }

    public function getTaxTable(string $key): array
    {
        $cacheItem = $this->cache->getItem($key);

        if (!$cacheItem->isHit()) {
            $taxRules = $this->entityManager->getRepository(TaxRule::class)->findAll();
            $taxTable = $this->buildTaxTable($taxRules);
            $cacheItem->set($taxTable);
            $this->cache->save($cacheItem);
        }

        return $cacheItem->get();
    }

    private function buildTaxTable(array $taxRules): array
    {
        $taxTable = [];
        foreach ($taxRules as $rule) {
            $taxTable[] = [
                'name' => $rule->getName(),
                'effective_from' => $rule->getEffectiveFrom()->format('Y-m-d'),
                'effective_to' => $rule->getEffectiveTo() ? $rule->getEffectiveTo()->format('Y-m-d') : null,
                'type' => $rule->getType(),
            ];
        }

        return $taxTable;
    }
}
