<?php

namespace App\Tests\Payroll;

use App\Controller\Payroll\Api\TaxRuleApiController;
use App\Payroll\Entity\TaxBracket;
use App\Payroll\Entity\TaxRule;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class TaxRuleApiControllerTest extends TestCase
{
    public function testListReturnsRules(): void
    {
        $rule = new TaxRule('Test rule', new \DateTimeImmutable('2025-01-01'));
        $b1 = new TaxBracket($rule, '0.00', '10.0');
        $rule->addTaxBracket($b1);

        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);
        $repo->method('findBy')->willReturn([$rule]);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repo);

        $validator = $this->createMock(ValidatorInterface::class);
        $violations = $this->createMock(\Symfony\Component\Validator\ConstraintViolationListInterface::class);
        $violations->method('count')->willReturn(0);
        $validator->method('validate')->willReturn($violations);

        $container = $this->createMock(ContainerInterface::class);
        $container->method('has')->willReturn(false);

        $exportService = $this->createMock(\App\Service\DataExportService::class);
        $importService = $this->createMock(\App\Service\DataImportService::class);

        $controller = new TaxRuleApiController($em, $validator, $exportService, $importService);
        $controller->setContainer($container);

        $resp = $controller->list();
        $this->assertInstanceOf(JsonResponse::class, $resp);
        $data = json_decode($resp->getContent(), true);
        $this->assertIsArray($data);
        $this->assertCount(1, $data);
        $this->assertEquals('Test rule', $data[0]['name']);
    }

    public function testCreateReturns201(): void
    {
        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repo);
        $em->expects($this->any())->method('persist');
        $em->expects($this->any())->method('flush');

        $validator = $this->createMock(ValidatorInterface::class);
        $violations = $this->createMock(\Symfony\Component\Validator\ConstraintViolationListInterface::class);
        $violations->method('count')->willReturn(0);
        $validator->method('validate')->willReturn($violations);

        $container = $this->createMock(ContainerInterface::class);
        $container->method('has')->willReturn(false);

        $exportService = $this->createMock(\App\Service\DataExportService::class);
        $importService = $this->createMock(\App\Service\DataImportService::class);

        $controller = new TaxRuleApiController($em, $validator, $exportService, $importService);
        $controller->setContainer($container);

        $payload = [
            'name' => 'API Rule',
            'effective_from' => '2025-01-01',
            'brackets' => [
                ['lower' => 0.0, 'upper' => 1000.0, 'rate' => 10.0, 'fixed' => null],
            ],
        ];

        $request = new Request([], [], [], [], [], [], json_encode($payload));
        $resp = $controller->create($request);
        $this->assertInstanceOf(JsonResponse::class, $resp);
        $this->assertEquals(201, $resp->getStatusCode());
        $body = json_decode($resp->getContent(), true);
        $this->assertArrayHasKey('id', $body);
    }

    public function testCreateWithInvalidData(): void
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $validator = $this->createMock(ValidatorInterface::class);
        $violations = $this->createMock(\Symfony\Component\Validator\ConstraintViolationListInterface::class);
        $violations->method('count')->willReturn(1); // Симулируем ошибку валидации
        $validator->method('validate')->willReturn($violations);

        $controller = new TaxRuleApiController($em, $validator);

        $payload = [
            'name' => '', // Некорректное имя
            'effective_from' => 'invalid-date', // Некорректная дата
        ];

        $request = new Request([], [], [], [], [], [], json_encode($payload));
        $resp = $controller->create($request);

        $this->assertInstanceOf(JsonResponse::class, $resp);
        $this->assertEquals(400, $resp->getStatusCode());
        $body = json_decode($resp->getContent(), true);
        $this->assertArrayHasKey('errors', $body);
    }

    public function testUpdateReturns200(): void
    {
        $rule = new TaxRule('Old Rule', new \DateTimeImmutable('2025-01-01'));

        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);
        $repo->method('find')->willReturn($rule);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repo);
        $em->expects($this->any())->method('flush');

        $validator = $this->createMock(ValidatorInterface::class);
        $violations = $this->createMock(\Symfony\Component\Validator\ConstraintViolationListInterface::class);
        $violations->method('count')->willReturn(0);
        $validator->method('validate')->willReturn($violations);

        $container = $this->createMock(ContainerInterface::class);
        $container->method('has')->willReturn(false);

        $exportService = $this->createMock(\App\Service\DataExportService::class);
        $importService = $this->createMock(\App\Service\DataImportService::class);

        $controller = new TaxRuleApiController($em, $validator, $exportService, $importService);
        $controller->setContainer($container);

        $payload = [
            'name' => 'Updated Rule',
            'effective_from' => '2025-02-01',
        ];

        $request = new Request([], [], [], [], [], [], json_encode($payload));
        $resp = $controller->update(1, $request);
        $this->assertInstanceOf(JsonResponse::class, $resp);
        $this->assertEquals(200, $resp->getStatusCode());
        $body = json_decode($resp->getContent(), true);
        $this->assertEquals('Updated Rule', $body['name']);
    }

    public function testUpdateNonExistentRule(): void
    {
        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);
        $repo->method('find')->willReturn(null); // Симулируем отсутствие сущности

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repo);

        $validator = $this->createMock(ValidatorInterface::class);
        $controller = new TaxRuleApiController($em, $validator);

        $payload = [
            'name' => 'Updated Rule',
            'effective_from' => '2025-02-01',
        ];

        $request = new Request([], [], [], [], [], [], json_encode($payload));
        $resp = $controller->update(999, $request); // ID несуществующего правила

        $this->assertInstanceOf(JsonResponse::class, $resp);
        $this->assertEquals(404, $resp->getStatusCode());
        $body = json_decode($resp->getContent(), true);
        $this->assertArrayHasKey('error', $body);
    }

    public function testDeleteReturns204(): void
    {
        $rule = new TaxRule('Rule to Delete', new \DateTimeImmutable('2025-01-01'));

        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);
        $repo->method('find')->willReturn($rule);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repo);
        $em->expects($this->any())->method('remove');
        $em->expects($this->any())->method('flush');

        $validator = $this->createMock(ValidatorInterface::class);
        $violations = $this->createMock(\Symfony\Component\Validator\ConstraintViolationListInterface::class);
        $violations->method('count')->willReturn(0);
        $validator->method('validate')->willReturn($violations);

        $container = $this->createMock(ContainerInterface::class);
        $container->method('has')->willReturn(false);

        $exportService = $this->createMock(\App\Service\DataExportService::class);
        $importService = $this->createMock(\App\Service\DataImportService::class);

        $controller = new TaxRuleApiController($em, $validator, $exportService, $importService);
        $controller->setContainer($container);

        $resp = $controller->delete(1);
        $this->assertInstanceOf(JsonResponse::class, $resp);
        $this->assertEquals(204, $resp->getStatusCode());
    }

    public function testDeleteNonExistentRule(): void
    {
        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);
        $repo->method('find')->willReturn(null); // Симулируем отсутствие сущности

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repo);

        $validator = $this->createMock(ValidatorInterface::class);
        $controller = new TaxRuleApiController($em, $validator);

        $resp = $controller->delete(999); // ID несуществующего правила

        $this->assertInstanceOf(JsonResponse::class, $resp);
        $this->assertEquals(404, $resp->getStatusCode());
        $body = json_decode($resp->getContent(), true);
        $this->assertArrayHasKey('error', $body);
    }

    public function testTaxTableCacheService(): void
    {
        $cache = $this->createMock(\Psr\Cache\CacheItemPoolInterface::class);
        $cacheItem = $this->createMock(\Psr\Cache\CacheItemInterface::class);

        $cache->method('getItem')->willReturn($cacheItem);
        $cacheItem->method('isHit')->willReturn(false);
        $cacheItem->method('get')->willReturn([
            [
                'name' => 'Test Tax Rule',
                'effective_from' => '2025-01-01',
                'effective_to' => null,
                'type' => 'progressive',
            ],
        ]);
        $cacheItem->expects($this->once())->method('set');
        $cache->expects($this->once())->method('save');

        $taxRule = new TaxRule('Test Tax Rule', new \DateTimeImmutable('2025-01-01'));
        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);
        $repo->method('findAll')->willReturn([$taxRule]);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repo);

        $service = new \App\Service\TaxTableCacheService($cache, $em);
        $result = $service->getTaxTable('tax_table_key');

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertEquals('Test Tax Rule', $result[0]['name']);
    }
}
