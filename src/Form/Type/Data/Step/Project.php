<?php

namespace App\Form\Type\Data\Step;

use App\Enum\ProjectType;
use Symfony\Component\Validator\Constraints as Assert;

class Project
{
    #[Assert\NotBlank]
    public ProjectType $type;
}
