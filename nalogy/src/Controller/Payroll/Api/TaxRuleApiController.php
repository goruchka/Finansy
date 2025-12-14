<?php

namespace App\Controller\Payroll\Api;

use App\Payroll\Entity\TaxBracket;
use App\Payroll\Entity\TaxRule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Service\DataExportService;
use App\Service\DataImportService;

/** @Route("/api/payroll/tax-rules") */
class TaxRuleApiController extends AbstractController
{
    private EntityManagerInterface $em;
    private ValidatorInterface $validator;
    private DataExportService $exportService;
    private DataImportService $importService;

    public function __construct(EntityManagerInterface $em, ValidatorInterface $validator, DataExportService $exportService, DataImportService $importService)
    {
        $this->em = $em;
        $this->validator = $validator;
        $this->exportService = $exportService;
        $this->importService = $importService;
    }

    /** @Route("", methods={"GET"}) */
    public function list(): JsonResponse
    {
        $items = $this->em->getRepository(TaxRule::class)->findBy([], ['effectiveFrom' => 'DESC']);
        $out = array_map(function (TaxRule $r) {
            $br = [];
            foreach ($r->getTaxBrackets() as $b) {
                $br[] = [
                    'lower' => (float) $b->getLowerBound(),
                    'upper' => null !== $b->getUpperBound() ? (float) $b->getUpperBound() : null,
                    'rate' => (float) $b->getRate(),
                    'fixed' => null !== $b->getFixedAmount() ? (float) $b->getFixedAmount() : null,
                ];
            }

            return [
                'id' => $r->getId(),
                'name' => $r->getName(),
                'effective_from' => $r->getEffectiveFrom()->format('Y-m-d'),
                'effective_to' => $r->getEffectiveTo()?->format('Y-m-d'),
                'type' => $r->getType(),
                'brackets' => $br,
            ];
        }, $items);

        return new JsonResponse($out);
    }

    /** @Route("/{id}", methods={"GET"}) */
    public function get(TaxRule $rule): JsonResponse
    {
        $br = [];
        foreach ($rule->getTaxBrackets() as $b) {
            $br[] = [
                'lower' => (float) $b->getLowerBound(),
                'upper' => null !== $b->getUpperBound() ? (float) $b->getUpperBound() : null,
                'rate' => (float) $b->getRate(),
                'fixed' => null !== $b->getFixedAmount() ? (float) $b->getFixedAmount() : null,
            ];
        }

        return new JsonResponse([
            'id' => $rule->getId(),
            'name' => $rule->getName(),
            'effective_from' => $rule->getEffectiveFrom()->format('Y-m-d'),
            'effective_to' => $rule->getEffectiveTo()?->format('Y-m-d'),
            'type' => $rule->getType(),
            'brackets' => $br,
        ]);
    }

    /** @Route("", methods={"POST"}) */
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $name = $data['name'] ?? null;
        $from = isset($data['effective_from']) ? new \DateTimeImmutable($data['effective_from']) : new \DateTimeImmutable();
        $to = isset($data['effective_to']) ? new \DateTimeImmutable($data['effective_to']) : null;
        $type = $data['type'] ?? 'progressive';

        $rule = new TaxRule($name ?? 'Unnamed', $from);
        $rule->setEffectiveTo($to);

        $brackets = $data['brackets'] ?? [];
        foreach ($brackets as $b) {
            $lower = (string) ($b['lower'] ?? '0');
            $upper = isset($b['upper']) ? (string) $b['upper'] : null;
            $rate = (string) ($b['rate'] ?? '0');
            $tb = new TaxBracket($rule, $lower, $rate);
            if (isset($b['fixed'])) {
                $tb->setFixedAmount((string) $b['fixed']);
            }
            $rule->addTaxBracket($tb);
            $this->em->persist($tb);
        }

        $errors = $this->validator->validate($rule);
        if (count($errors) > 0) {
            $errs = [];
            foreach ($errors as $e) {
                $errs[] = $e->getPropertyPath().': '.$e->getMessage();
            }

            return new JsonResponse(['errors' => $errs], 400);
        }

        $this->em->persist($rule);
        $this->em->flush();

        // clear tax rules cache pool if present
        if ($this->container->has('cache.pool.payroll.tax_rules')) {
            $pool = $this->container->get('cache.pool.payroll.tax_rules');
            if ($pool instanceof \Psr\Cache\CacheItemPoolInterface) {
                $pool->clear();
            }
        }

        return new JsonResponse(['id' => $rule->getId()], 201);
    }

    /** @Route("/{id}", methods={"PUT","PATCH"}) */
    public function update(int $id, Request $request): JsonResponse
    {
        $rule = $this->em->getRepository(TaxRule::class)->find($id);
        if (!$rule) {
            return new JsonResponse(['error' => 'TaxRule not found'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];
        if (array_key_exists('name', $data)) {
            $rule->setName($data['name']);
        }
        if (array_key_exists('effective_from', $data)) {
            $rule->setEffectiveFrom(new \DateTimeImmutable($data['effective_from']));
        }
        if (array_key_exists('effective_to', $data)) {
            $rule->setEffectiveTo(null !== $data['effective_to'] ? new \DateTimeImmutable($data['effective_to']) : null);
        }

        if (array_key_exists('brackets', $data)) {
            foreach ($rule->getTaxBrackets() as $existing) {
                $this->em->remove($existing);
            }
            foreach ($data['brackets'] as $b) {
                $lower = (string) ($b['lower'] ?? '0');
                $upper = isset($b['upper']) ? (string) $b['upper'] : null;
                $rate = (string) ($b['rate'] ?? '0');
                $tb = new TaxBracket($rule, $lower, $rate);
                if (isset($b['fixed'])) {
                    $tb->setFixedAmount((string) $b['fixed']);
                }
                $rule->addTaxBracket($tb);
                $this->em->persist($tb);
            }
        }

        $errors = $this->validator->validate($rule);
        if (count($errors) > 0) {
            $errs = [];
            foreach ($errors as $e) {
                $errs[] = $e->getPropertyPath().': '.$e->getMessage();
            }

            return new JsonResponse(['errors' => $errs], 400);
        }

        $this->em->flush();

        if ($this->container->has('cache.pool.payroll.tax_rules')) {
            $pool = $this->container->get('cache.pool.payroll.tax_rules');
            if ($pool instanceof \Psr\Cache\CacheItemPoolInterface) {
                $pool->clear();
            }
        }

        return new JsonResponse(['ok' => true]);
    }

    /** @Route("/{id}", methods={"DELETE"}) */
    public function delete(int $id): JsonResponse
    {
        $rule = $this->em->getRepository(TaxRule::class)->find($id);
        if (!$rule) {
            return new JsonResponse(['error' => 'TaxRule not found'], 404);
        }

        foreach ($rule->getTaxBrackets() as $b) {
            $this->em->remove($b);
        }
        $this->em->remove($rule);
        $this->em->flush();

        if ($this->container->has('cache.pool.payroll.tax_rules')) {
            $pool = $this->container->get('cache.pool.payroll.tax_rules');
            if ($pool instanceof \Psr\Cache\CacheItemPoolInterface) {
                $pool->clear();
            }
        }

        return new JsonResponse(null, 204);
    }

    /** @Route("/export", methods={"GET"}) */
    public function export(): StreamedResponse
    {
        $taxRules = $this->em->getRepository(TaxRule::class)->findAll();
        return $this->exportService->exportTaxRules($taxRules);
    }

    /** @Route("/import", methods={"POST"}) */
    public function import(Request $request): JsonResponse
    {
        $file = $request->files->get('file');

        if (!$file || !$file->isValid()) {
            return new JsonResponse(['error' => 'Invalid file upload'], 400);
        }

        $this->importService->importTaxRules($file->getPathname());

        return new JsonResponse(['message' => 'Import successful'], 200);
    }
}
