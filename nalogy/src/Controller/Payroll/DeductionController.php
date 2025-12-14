<?php

namespace App\Controller\Payroll;

use App\Form\Payroll\DeductionType;
use App\Payroll\Entity\Deduction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DeductionController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * @Route("/payroll/deductions", name="payroll_deduction_list")
     */
    public function list(): Response
    {
        $repo = $this->em->getRepository(Deduction::class);
        $items = $repo->findBy([], ['id' => 'DESC']);

        return $this->render('payroll/deduction/list.html.twig', ['items' => $items]);
    }

    /**
     * @Route("/payroll/deductions/new", name="payroll_deduction_new")
     */
    public function new(Request $request): Response
    {
        $item = new Deduction();
        $form = $this->createForm(DeductionType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($item);
            $this->em->flush();

            return $this->redirectToRoute('payroll_deduction_list');
        }

        return $this->render('payroll/deduction/form.html.twig', ['form' => $form->createView()]);
    }

    /**
     * @Route("/payroll/deductions/{id}/edit", name="payroll_deduction_edit")
     */
    public function edit(Deduction $item, Request $request): Response
    {
        $form = $this->createForm(DeductionType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();

            return $this->redirectToRoute('payroll_deduction_list');
        }

        return $this->render('payroll/deduction/form.html.twig', ['form' => $form->createView()]);
    }

    /**
     * @Route("/payroll/deductions/{id}/delete", name="payroll_deduction_delete", methods={"POST"})
     */
    public function delete(Deduction $item, Request $request): Response
    {
        $token = $request->request->get('_token');
        if (!is_string($token)) {
            $token = null;
        }
        if (!$this->isCsrfTokenValid('delete-deduction'.$item->getId(), $token)) {
            $this->addFlash('error', 'Invalid CSRF token');

            return $this->redirectToRoute('payroll_deduction_list');
        }

        $this->em->remove($item);
        $this->em->flush();

        return $this->redirectToRoute('payroll_deduction_list');
    }
}
