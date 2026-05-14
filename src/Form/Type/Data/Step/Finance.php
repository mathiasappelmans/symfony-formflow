<?php

namespace App\Form\Type\Data\Step;

use Symfony\Component\Validator\Constraints as Assert;


class Finance
{
    #[Assert\Positive(groups: ['finance'])]
    public ?int $propertyPrice = null;

    #[Assert\Positive(groups: ['finance'])]
    public ?int $deposit = null;
}
