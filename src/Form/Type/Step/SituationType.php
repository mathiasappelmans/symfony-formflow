<?php

namespace App\Form\Type\Step;

use App\Form\Type\Data\Step\Situation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SituationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('monthlyIncome', MoneyType::class, [
                'label' => 'Revenus mensuels'
            ])
            ->add('existingLoans', MoneyType::class, [
                'label' => 'Crédits en cours'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Situation::class,
        ]);
    }
}
