<?php

namespace App\Form\Payroll;

use App\Payroll\Entity\TaxBracket;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaxBracketType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('lowerBound', TextType::class, ['label' => 'Lower bound'])
            ->add('upperBound', TextType::class, ['label' => 'Upper bound', 'required' => false])
            ->add('rate', TextType::class, ['label' => 'Rate'])
            ->add('fixedAmount', TextType::class, ['label' => 'Fixed amount', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => TaxBracket::class,
        ]);
    }
}
