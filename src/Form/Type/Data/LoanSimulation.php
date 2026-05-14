<?php

namespace App\Form\Type\Data;

use App\Form\Type\Data\Step\Finance;
use App\Form\Type\Data\Step\Project;
use App\Form\Type\Data\Step\Situation;
use Symfony\Component\Validator\Constraints as Assert;

class LoanSimulation
{
    #[Assert\Valid(groups: ['project'])]
    public Project $project;

    #[Assert\Valid(groups: ['finance'])]
    public Finance $finance;

    #[Assert\Valid(groups: ['situation'])]
    public Situation $situation;

    public string $currentStep = 'project';
}
