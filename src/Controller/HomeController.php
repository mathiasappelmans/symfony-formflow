<?php

namespace App\Controller;

use App\Form\Type\Data\LoanSimulation;
use App\Form\Type\LoanSimulationType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Flow\FormFlowInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request): Response
    {
        /** @var FormFlowInterface $form */
        $flow = $this
            ->createForm(LoanSimulationType::class, new LoanSimulation())
            ->handleRequest($request);

        if ($flow->isSubmitted() && $flow->isValid() && $flow->isFinished()) {
            /** @var LoanSimulation $data */
            $data = $flow->getData();

            return $this->render('home/index.html.twig', [
                'loanSimulation' => $data
            ]);
        }

        return $this->render('home/index.html.twig', [
            'form' => $flow->getStepForm(),
        ]);
    }
}
