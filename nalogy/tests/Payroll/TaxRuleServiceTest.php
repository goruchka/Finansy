<?php

use App\Payroll\Entity\TaxBracket;
use App\Payroll\Entity\TaxRule;
use App\Payroll\Repository\TaxRuleRepository;
use App\Payroll\Service\TaxRuleService;
use PHPUnit\Framework\TestCase;

class TaxRuleServiceTest extends TestCase
{
    public function testGetActiveBracketsNormalizesAndSorts(): void
    {
        $date = new DateTimeImmutable('2025-01-01');

        $rule = new TaxRule('Test rule', $date);
        $b1 = new TaxBracket($rule, '1000.00', '20.0');
        $b1->setTaxRule($rule);
        $b2 = new TaxBracket($rule, '0.00', '10.0');
        $b2->setTaxRule($rule);
        $b3 = new TaxBracket($rule, '5000.00', '30.0');
        $b3->setTaxRule($rule);

        $rule->addTaxBracket($b1);
        $rule->addTaxBracket($b2);
        $rule->addTaxBracket($b3);

        $repo = $this->createMock(TaxRuleRepository::class);
        $repo->method('findActiveForDate')->willReturn($rule);

        $service = new TaxRuleService($repo);
        $brackets = $service->getActiveBrackets($date);

        $this->assertCount(3, $brackets);
        $this->assertEquals(0.0, $brackets[0]['lower']);
        $this->assertEquals(1000.0, $brackets[1]['lower']);
        $this->assertEquals(5000.0, $brackets[2]['lower']);
        $this->assertEquals(0.10, $brackets[0]['rate']);
        $this->assertEquals(0.20, $brackets[1]['rate']);
        $this->assertEquals(0.30, $brackets[2]['rate']);
    }
}
