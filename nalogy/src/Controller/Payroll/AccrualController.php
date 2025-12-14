<?php

namespace App\Controller\Payroll;

use App\Form\Payroll\AccrualType;
use App\Payroll\Entity\Accrual;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AccrualController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * @Route("/payroll/accruals", name="payroll_accrual_list")
     */
    public function list(): Response
    {
        $repo = $this->em->getRepository(Accrual::class);
        $items = $repo->findBy([], ['id' => 'DESC']);

        return $this->render('payroll/accrual/list.html.twig', ['items' => $items]);
    }

    /**
     * @Route("/payroll/accruals/new", name="payroll_accrual_new")
     */
    public function new(Request $request): Response
    {
        $item = new Accrual();
        $form = $this->createForm(AccrualType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($item);
            $this->em->flush();

            return $this->redirectToRoute('payroll_accrual_list');
        }

        return $this->render('payroll/accrual/form.html.twig', ['form' => $form->createView()]);
    }

    /**
     * @Route("/payroll/accruals/{id}/edit", name="payroll_accrual_edit")
     */
    public function edit(Accrual $item, Request $request): Response
    {
        $form = $this->createForm(AccrualType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();

            return $this->redirectToRoute('payroll_accrual_list');
        }

        return $this->render('payroll/accrual/form.html.twig', ['form' => $form->createView()]);
    }

    /**
     * @Route("/payroll/accruals/{id}/delete", name="payroll_accrual_delete", methods={"POST"})
     */
    public function delete(Accrual $item, Request $request): Response
    {
        $token = $request->request->get('_token');
        if (!is_string($token)) {
            $token = null;
        }
        if (!$this->isCsrfTokenValid('delete-accrual'.$item->getId(), $token)) {
            $this->addFlash('error', 'Invalid CSRF token');

            return $this->redirectToRoute('payroll_accrual_list');
        }

        $this->em->remove($item);
        $this->em->flush();

        return $this->redirectToRoute('payroll_accrual_list');
    }
}
