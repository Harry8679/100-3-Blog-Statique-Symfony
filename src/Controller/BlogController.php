<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BlogController extends AbstractController
{
    // Les articles sont stockés directement dans le controller
    // (pas de base de données pour l'instant)
    private array $articles = [
        [
            'id'      => 1,
            'titre'   => 'Bienvenue sur mon blog',
            'extrait' => 'Ceci est mon premier article. Je vais partager mes découvertes sur le développement web.',
            'date'    => '01 janvier 2025',
        ],
        [
            'id'      => 2,
            'titre'   => 'Pourquoi j\'apprends Symfony',
            'extrait' => 'Symfony est un framework PHP puissant et structuré. Voici pourquoi je l\'ai choisi.',
            'date'    => '15 janvier 2025',
        ],
        [
            'id'      => 3,
            'titre'   => 'Les bases de Twig',
            'extrait' => 'Twig est le moteur de templates de Symfony. Il rend le HTML dynamique et propre.',
            'date'    => '01 février 2025',
        ],
    ];

    // Route : /blog  → liste de tous les articles
    #[Route('/blog', name: 'app_blog')]
    public function index(): Response
    {
        return $this->render('blog/index.html.twig', [
            'articles' => $this->articles,
        ]);
    }

    // Route : /blog/{id}  → un seul article
    #[Route('/blog/{id}', name: 'app_blog_show')]
    public function show(int $id): Response
    {
        // On cherche l'article dont l'id correspond
        $article = null;

        foreach ($this->articles as $item) {
            if ($item['id'] === $id) {
                $article = $item;
            }
        }

        // Si l'article n'existe pas, on renvoie une page 404
        if ($article === null) {
            throw $this->createNotFoundException('Article introuvable');
        }

        return $this->render('blog/show.html.twig', [
            'article' => $article,
        ]);
    }
}