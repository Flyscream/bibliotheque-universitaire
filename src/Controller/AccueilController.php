<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AccueilController extends AbstractController
{
    #[Route('/app_accueil', name: 'accueil')]
    public function bibliotheque(): Response
    {
        return $this->render('app_accueil/bibliotheque.html.twig');
    }
}