<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    #[Route('/accueil', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('accueil/index.html.twig', [
            'controller_name' => 'AccueilController',
        ]);
    }
    #[Route('/bonjour/{med}', name: 'app_bonjour')]
public function bonjour(string $med): Response
{
    return new Response("<h1>Bonjour $med ! Bienvenue sur Symfony 7.4</h1>");
}
#[Route('/profil/{id}', name: 'app_profil', requirements: ['id' => '\d+'], defaults: ['id' => 1])]
public function profil(int $id): Response
{
    return new Response("<h1>gomri + abdelfatah n°$id</h1>");
}
}
