<?php

namespace App\Controller;

use App\Repository\CoursRepository;
use App\Repository\EvenementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    
    #[Route('/', name: 'home')]
    public function index(CoursRepository $coursRepository, EvenementRepository $evenementRepository): Response
    {
        
        $cours = $coursRepository->findBy([], [], 6);
        $evenements = $evenementRepository->findBy([], [], 3);
        dump($evenements);
        return $this->render('pages/index.html.twig', [
            'cours' => $cours,
            'evenements' => $evenements,
        ]);
    }

    public function indexCours( CoursRepository $coursRepository): Response
{
    $cours = $coursRepository->findAll(); // Récupérer tous les cours
    return $this->render('cours/index.html.twig', [
        'cours' => $cours, // Passer les cours à la vue
]);
}

}