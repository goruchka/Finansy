<?php

namespace App\Form\Payroll;

use App\Payroll\Entity\Employee;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('fullName', TextType::class)
            ->add('iin', TextType::class)
            ->add('employmentType', ChoiceType::class, [
                'choices' => [
                    'Full time' => 'full_time',
                    'Part time' => 'part_time',
                    'Contract' => 'contract',
                ],
            ])
            ->add('bankAccount', TextType::class, ['required' => false])
            ->add('baseSalary', MoneyType::class, ['currency' => 'KZT', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Employee::class,
            'csrf_protection' => true,
        ]);
    }
}
