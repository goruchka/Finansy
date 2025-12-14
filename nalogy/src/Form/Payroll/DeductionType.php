<?php

namespace App\Form\Payroll;

use App\Entity\Employee;
use App\Payroll\Entity\Deduction;
use App\Payroll\Entity\PayrollPeriod;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DeductionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('employee', EntityType::class, [
                'class' => Employee::class,
                'choice_label' => 'fullName',
            ])
            ->add('period', EntityType::class, [
                'class' => PayrollPeriod::class,
                'choice_label' => function (PayrollPeriod $p) {
                    return $p->getStartDate()->format('Y-m-d').' — '.$p->getEndDate()->format('Y-m-d');
                },
            ])
            ->add('amount', NumberType::class, ['scale' => 2])
            ->add('description', TextareaType::class, ['required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => Deduction::class]);
    }
}
