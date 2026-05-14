<?php

namespace App\Form\Type;

use App\Form\Type\Data\LoanSimulation;
use App\Form\Type\Step\FinanceType;
use App\Form\Type\Step\ProjectType;
use App\Form\Type\Step\SituationType;
use Symfony\Component\Form\Flow\AbstractFlowType;
use Symfony\Component\Form\Flow\FormFlowBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LoanSimulationType extends AbstractFlowType
{
    public function buildFormFlow(FormFlowBuilderInterface $builder, array $options): void
    {
        $builder
            ->addStep('project', ProjectType::class)
            ->addStep('finance', FinanceType::class)
            ->addStep('situation', SituationType::class);

        $builder->add('navigator', LoanSimulationNavigatorType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LoanSimulation::class,
            'step_property_path' => 'currentStep'
        ]);
    }
}
