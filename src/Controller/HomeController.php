<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Si l'utilisateur est déjà connecté, le rediriger vers le dashboard
        if ($this->getUser()) {
            return $this->redirectToRoute('patient_dashboard');
        }

        return $this->redirectToRoute('app_login');
    }
}
