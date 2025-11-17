<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LivreController extends AbstractController
{
    private array $livres = [
        1 => [
            'id' => 1,
            'titre' => 'Introduction aux Algorithmes',
            'auteur' => 'Thomas H. Cormen',
            'isbn' => '978-2100545261',
            'genre' => 'informatique',
            'annee_publication' => 2010,
            'nombre_pages' => 1200,
            'disponible' => true,
            'nombre_exemplaires' => 3,
            'resume' => 'Manuel de référence couvrant les algorithmes fondamentaux et les structures de données.',
            'editeur' => 'Dunod',
            'cote' => 'INF.004.COR'
        ],
        2 => [
            'id' => 2,
            'titre' => 'Le Rouge et le Noir',
            'auteur' => 'Stendhal',
            'isbn' => '978-2253008024',
            'genre' => 'litterature',
            'annee_publication' => 1830,
            'nombre_pages' => 720,
            'disponible' => false,
            'nombre_exemplaires' => 0,
            'resume' => 'Roman emblématique du XIXe siècle suivant les ambitions de Julien Sorel.',
            'editeur' => 'Gallimard',
            'cote' => 'LIT.840.STE'
        ],
        3 => [
            'id' => 3,
            'titre' => 'Physique Quantique - Fondements et Applications',
            'auteur' => 'Michel Le Bellac',
            'isbn' => '978-2759807802',
            'genre' => 'sciences',
            'annee_publication' => 2013,
            'nombre_pages' => 450,
            'disponible' => true,
            'nombre_exemplaires' => 2,
            'resume' => 'Introduction moderne à la mécanique quantique avec applications pratiques.',
            'editeur' => 'EDP Sciences',
            'cote' => 'PHY.530.LEB'
        ]
    ];

    #[Route('/catalogue', name: 'app_catalogue_liste')]
    public function catalogue(): Response
    {
        return $this->render('app_accueil/catalogue/app_catalogue_liste.html.twig', [
            'livres' => $this->livres,
        ]);
    }

    #[Route('/livre/{id}', name: 'app_livre_detail')]
    public function detail(int $id): Response
    {
        if (!isset($this->livres[$id])) {
            throw $this->createNotFoundException("Livre avec l'ID $id non trouvé.");
        }

        return $this->render('app_accueil/catalogue/detail.html.twig', [
            'livre' => $this->livres[$id],
        ]);
    }

    #[Route('/catalogue/genre/{genre}', name: 'app_catalogue_genre')]
    public function filtrerParGenre(string $genre): Response
    {
        $genresDisponibles = ['informatique', 'litterature', 'sciences', 'histoire'];

        if (!in_array($genre, $genresDisponibles)) {
            throw $this->createNotFoundException("Genre '$genre' non reconnu.");
        }

        $livresFiltres = array_filter($this->livres, fn($livre) => $livre['genre'] === $genre);

        return $this->render('app_accueil/catalogue/genre.html.twig', [
            'livres' => $livresFiltres,
            'genre' => $genre,
        ]);
    }

    #[Route('/api/catalogue', name: 'api_catalogue')]
    public function apiCatalogue(): JsonResponse
    {
        return new JsonResponse($this->livres);
    }

    #[Route('/statistiques', name: 'app_statistiques')]
    public function statistiques(): Response
    {
        $total = count($this->livres);
        $genres = [];
        $disponibles = 0;
        $empruntes = 0;
        $auteurs = [];

        foreach ($this->livres as $livre) {
            $genres[$livre['genre']] = ($genres[$livre['genre']] ?? 0) + 1;
            $livre['disponible'] ? $disponibles++ : $empruntes++;
            $auteurs[$livre['auteur']] = ($auteurs[$livre['auteur']] ?? 0) + 1;
        }

        arsort($auteurs);
        $auteurTop = array_key_first($auteurs);

        return $this->render('app_accueil/catalogue/statistiques.html.twig', [
            'total' => $total,
            'genres' => $genres,
            'disponibles' => $disponibles,
            'empruntes' => $empruntes,
            'auteurTop' => $auteurTop,
        ]);
    }
}