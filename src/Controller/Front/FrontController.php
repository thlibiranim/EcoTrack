<?php

namespace App\Controller\Front;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FrontController extends AbstractController
{
    #[Route('/', name: 'front_home')]
    public function index(): Response
    {
        return $this->render('front/home_front.html.twig');

    }
    #[Route('/evenements', name: 'app_front_evenements')]
public function evenements(): Response
{
    return $this->render('front/evenements.html.twig');
}
#[Route('/depots', name: 'app_front_depots')]
public function depots(): Response
{
    return $this->render('front/depots.html.twig');
}
#[Route('/signalements', name: 'app_front_signalements')]
public function signalements(): Response
{
    return $this->render('front/signalements.html.twig');
}
#[Route('/contact', name: 'app_front_contact')]
public function contact(): Response
{
    return $this->render('front/contact.html.twig');
}



}