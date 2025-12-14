<?php

namespace App\Controller\Payroll;

use App\Form\Payroll\EmployeeType;
use App\Payroll\Entity\Employee;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/payroll/employees')]
class EmployeeUiController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('', name: 'payroll_ui_employee_list', methods: ['GET'])]
    public function index(): Response
    {
        $repo = $this->em->getRepository(Employee::class);
        $items = $repo->findAll();

        return $this->render('payroll/employee/list.html.twig', ['employees' => $items]);
    }

    #[Route('/create', name: 'payroll_ui_employee_create', methods: ['GET', 'POST'])]
    public function create(Request $req): Response
    {
        $employee = new Employee('', '', 'full_time');
        $form = $this->createForm(EmployeeType::class, $employee);
        $form->handleRequest($req);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $this->em->persist($employee);
                $this->em->flush();

                return new RedirectResponse($this->generateUrl('payroll_ui_employee_list'));
            }
        }

        return $this->render('payroll/employee/form.html.twig', ['form' => $form->createView(), 'employee' => null]);
    }

    #[Route('/{id}/edit', name: 'payroll_ui_employee_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $req): Response
    {
        $repo = $this->em->getRepository(Employee::class);
        $e = $repo->find($id);
        if (!$e) {
            throw $this->createNotFoundException('Employee not found');
        }

        $form = $this->createForm(EmployeeType::class, $e);
        $form->handleRequest($req);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $this->em->flush();

                return new RedirectResponse($this->generateUrl('payroll_ui_employee_list'));
            }
        }

        return $this->render('payroll/employee/form.html.twig', ['form' => $form->createView(), 'employee' => $e]);
    }

    #[Route('/{id}/delete', name: 'payroll_ui_employee_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $repo = $this->em->getRepository(Employee::class);
        $e = $repo->find($id);
        if ($e) {
            $this->em->remove($e);
            $this->em->flush();
        }

        return new RedirectResponse($this->generateUrl('payroll_ui_employee_list'));
    }
}
