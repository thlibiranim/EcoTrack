<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('base.html.twig');
    }

    #[Route('/profile', name: 'app_profile')]
    public function profile(): Response
    {
        return $this->render('profile.html.twig');
    }

    #[Route('/events', name: 'app_events')]
    public function events(): Response
    {
        return $this->render('events.html.twig');
    }

    #[Route('/deposits', name: 'app_deposits')]
    public function deposits(): Response
    {
        return $this->render('deposits.html.twig');
    }

    #[Route('/reports', name: 'app_reports')]
    public function reports(): Response
    {
        return $this->render('reports_new.html.twig');
    }

    #[Route('/blog', name: 'app_blog')]
    public function blog(): Response
    {
        return $this->render('blog.html.twig');
    }
}

