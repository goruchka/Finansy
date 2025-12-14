<?php

namespace App\Payroll\Service;

use App\Payroll\Entity\TaxRule;
use App\Payroll\Repository\TaxRuleRepository;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;

class TaxRuleService
{
    private TaxRuleRepository $repo;
    private ?CacheInterface $cache;
    private ?LoggerInterface $logger;

    public function __construct(TaxRuleRepository $repo, ?CacheInterface $cache = null, ?LoggerInterface $logger = null)
    {
        $this->repo = $repo;
        $this->cache = $cache;
        $this->logger = $logger;
    }

    /**
     * Return tax brackets for the active rule at given date.
     * Normalizes to array of ['lower'=>float,'upper'=>float|null,'rate'=>float,'fixed'=>float|null].
     *
     * @return array<int,array{lower:float,upper:float|null,rate:float,fixed:float|null}>
     */
    public function getActiveBrackets(?\DateTimeInterface $date = null): array
    {
        $date = $date ?? new \DateTimeImmutable();

        $cacheKey = 'payroll_taxrule_brackets_'.$date->format('Y-m-d');

        $compute = function () use ($date) {
            $rule = $this->repo->findActiveForDate($date);
            if (!$rule instanceof TaxRule) {
                return [];
            }

            $brackets = [];
            foreach ($rule->getTaxBrackets() as $b) {
                $rate = (float) $b->getRate();
                if ($rate > 1.0) {
                    $rate = $rate / 100.0;
                }
                $brackets[] = [
                    'lower' => (float) $b->getLowerBound(),
                    'upper' => null !== $b->getUpperBound() ? (float) $b->getUpperBound() : null,
                    'rate' => $rate,
                    'fixed' => null !== $b->getFixedAmount() ? (float) $b->getFixedAmount() : null,
                ];
            }

            usort($brackets, fn ($a, $b) => $a['lower'] <=> $b['lower']);

            return $brackets;
        };

        if ($this->cache instanceof CacheInterface) {
            try {
                return $this->cache->get($cacheKey, function () use ($compute) {
                    return $compute();
                });
            } catch (\Throwable $e) {
                if ($this->logger) {
                    $this->logger->warning('TaxRuleService cache failure: '.$e->getMessage());
                }

                return $compute();
            }
        }

        return $compute();
    }
}
