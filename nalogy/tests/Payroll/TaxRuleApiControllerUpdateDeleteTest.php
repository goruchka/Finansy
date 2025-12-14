<?php

use App\Controller\Payroll\Api\TaxRuleApiController;
use App\Payroll\Entity\TaxBracket;
use App\Payroll\Entity\TaxRule;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class TaxRuleApiControllerUpdateDeleteTest extends TestCase
{
    public function testUpdateReturnsOk(): void
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects($this->once())->method('flush');

        $violations = $this->createMock(Symfony\Component\Validator\ConstraintViolationListInterface::class);
        $violations->method('count')->willReturn(0);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn($violations);

        $container = $this->createMock(ContainerInterface::class);
        $container->method('has')->willReturn(false);

        $controller = new TaxRuleApiController($em, $validator);
        $controller->setContainer($container);

        $rule = new TaxRule('Existing', new DateTimeImmutable('2025-01-01'));

        $payload = [
            'name' => 'Updated name',
            'effective_from' => '2025-02-01',
            'brackets' => [
                ['lower' => 0.0, 'upper' => 1000.0, 'rate' => 10.0, 'fixed' => null],
            ],
        ];

        $request = new Request([], [], [], [], [], [], json_encode($payload));
        $resp = $controller->update($rule, $request);
        $this->assertInstanceOf(JsonResponse::class, $resp);
        $this->assertEquals(200, $resp->getStatusCode());
        $body = json_decode($resp->getContent(), true);
        $this->assertArrayHasKey('ok', $body);
        $this->assertTrue($body['ok']);
    }

    public function testDeleteReturns204(): void
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects($this->once())->method('remove');
        $em->expects($this->once())->method('flush');

        $violations = $this->createMock(Symfony\Component\Validator\ConstraintViolationListInterface::class);
        $violations->method('count')->willReturn(0);
        $validator = $this->createMock(ValidatorInterface::class);

        $container = $this->createMock(ContainerInterface::class);
        $container->method('has')->willReturn(false);

        $controller = new TaxRuleApiController($em, $validator ?? null);
        $controller->setContainer($container);

        $rule = new TaxRule('To delete', new DateTimeImmutable('2025-01-01'));
        $b = new TaxBracket($rule, '0.00', '10.0');
        $rule->addTaxBracket($b);

        $request = new Request([], ['_token' => 'dummy']);
        $resp = $controller->delete($rule);
        $this->assertEquals(204, $resp->getStatusCode());
    }
}
