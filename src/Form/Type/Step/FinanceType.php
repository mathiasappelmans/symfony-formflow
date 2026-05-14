<?php

namespace App\Form\Type\Step;

use App\Form\Type\Data\Step\Finance;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FinanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('propertyPrice', MoneyType::class, [
                'attr' => [
                    'min' => 0
                ],
                'html5' => true,
                'label' => 'Prix du bien'
            ])
            ->add('deposit', MoneyType::class, [
                'attr' => [
                    'min' => 0
                ],
                'html5' => true,
                'label' => 'Votre apport'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Finance::class,
        ]);
    }
}
