<?php

namespace App\Form\Payroll;

use App\Payroll\Entity\TaxRule;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaxRuleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class)
            ->add('effectiveFrom', DateType::class, ['widget' => 'single_text'])
            ->add('effectiveTo', DateType::class, ['widget' => 'single_text', 'required' => false])
            ->add('type', ChoiceType::class, ['choices' => ['progressive' => 'progressive'], 'required' => true])
            ->add('taxBrackets', CollectionType::class, [
                'entry_type' => TaxBracketType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => TaxRule::class,
        ]);
    }
}
