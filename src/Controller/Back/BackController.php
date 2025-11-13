<?php

namespace App\Controller\Back;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BackController extends AbstractController
{
    #[Route('/back/dashboard', name: 'back_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('back/dashboard.html.twig');
    }
}
