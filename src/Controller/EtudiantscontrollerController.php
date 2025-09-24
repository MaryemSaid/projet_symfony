<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EtudiantscontrollerController extends AbstractController
{
    #[Route('/etudiantscontroller', name: 'app_etudiantscontroller')]
    public function index(): Response
    {
        return $this->render('etudiantscontroller/index.html.twig', [
            'controller_name' => 'EtudiantscontrollerController', // msg simple
        ]);
    }
     
    #[Route('/listeEtudiant/{var}', name: 'listeEtudiant')]
    public function listEtudiants($var):Response //msg parametre
    {
        return new Response("Salut".$var);
    }

    #[Route('/showetudiant', name: 'showetudiant')]
    public function showetudiant()
    {
        return $this->render("etudiantscontroller/show.html.twig"); // (
        // une interface(=twig) ,(show.html.twig) doit etre sous le fichier etudiants
        // render renvoie une interface
    }

    #[Route('/showetudiant', name: 'showetudiant')]
    public function goToIndex()
    {
        return $this->redirectToRoute(route:"app_etudiantscontroller");
    }

    
    

}

