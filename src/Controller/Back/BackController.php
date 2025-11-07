<?php

namespace App\Controller\Back;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BackController extends AbstractController
{
    #[Route('/back/back', name: 'app_back_back')]
    public function index(): Response
    {
        return $this->render('back/back/index.html.twig', [
            'controller_name' => 'Back/BackController',
        ]);
    }
}
