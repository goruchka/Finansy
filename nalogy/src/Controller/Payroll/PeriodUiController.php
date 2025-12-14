<?php

namespace App\Controller\Payroll;

use App\Payroll\Entity\PayrollPeriod;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PeriodUiController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * @Route("/payroll/periods", name="payroll_periods_list")
     */
    public function list(): Response
    {
        $repo = $this->em->getRepository(PayrollPeriod::class);
        $periods = $repo->findBy([], ['startDate' => 'DESC']);

        return $this->render('payroll/period/list.html.twig', ['periods' => $periods]);
    }
}
