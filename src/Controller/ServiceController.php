<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ServiceController extends AbstractController
{
    #[Route('/service/{name}', name: 'app_service_show')]
    public function showService(string $name): Response
    {
        // On passe la variable "name" à la vue Twig
        return $this->render('service/showService.html.twig', [
            'name' => $name,
        ]);
    }

    #[Route('/go-to-index', name: 'app_go_to_index')]
    public function goToIndex(): Response
    {
        // Redirection vers la méthode index() du HomeController
        return $this->redirectToRoute('app_home');
    }
}
