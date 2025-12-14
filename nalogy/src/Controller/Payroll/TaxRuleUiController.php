<?php

namespace App\Controller\Payroll;

use App\Form\Payroll\TaxRuleType;
use App\Payroll\Entity\TaxRule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/** @Route("/payroll/tax-rules") */
class TaxRuleUiController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /** @Route("/", name="payroll_taxrule_list") */
    public function list(): Response
    {
        $items = $this->em->getRepository(TaxRule::class)->findBy([], ['effectiveFrom' => 'DESC']);

        return $this->render('payroll/tax_rule/list.html.twig', ['items' => $items]);
    }

    /** @Route("/new", name="payroll_taxrule_new") */
    public function new(Request $request): Response
    {
        $rule = new TaxRule('New rule', new \DateTimeImmutable());
        $form = $this->createForm(TaxRuleType::class, $rule);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($rule->getTaxBrackets() as $b) {
                $b->setTaxRule($rule);
                $this->em->persist($b);
            }
            $this->em->persist($rule);
            $this->em->flush();
            $this->addFlash('success', 'Tax rule created');

            return $this->redirectToRoute('payroll_taxrule_list');
        }

        return $this->render('payroll/tax_rule/form.html.twig', ['form' => $form->createView()]);
    }

    /** @Route("/{id}/edit", name="payroll_taxrule_edit") */
    public function edit(TaxRule $rule, Request $request): Response
    {
        $form = $this->createForm(TaxRuleType::class, $rule);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($rule->getTaxBrackets() as $b) {
                $b->setTaxRule($rule);
                $this->em->persist($b);
            }
            $this->em->flush();
            $this->addFlash('success', 'Tax rule updated');

            return $this->redirectToRoute('payroll_taxrule_list');
        }

        return $this->render('payroll/tax_rule/form.html.twig', ['form' => $form->createView(), 'rule' => $rule]);
    }

    /** @Route("/{id}/delete", name="payroll_taxrule_delete", methods={"POST"}) */
    public function delete(TaxRule $rule, Request $request): Response
    {
        $token = $request->request->get('_token');
        if (!is_string($token)) {
            $token = null;
        }
        if ($this->isCsrfTokenValid('delete_taxrule_'.$rule->getId(), $token)) {
            foreach ($rule->getTaxBrackets() as $b) {
                $this->em->remove($b);
            }
            $this->em->remove($rule);
            $this->em->flush();
            $this->addFlash('success', 'Tax rule deleted');
        }

        return $this->redirectToRoute('payroll_taxrule_list');
    }
}
