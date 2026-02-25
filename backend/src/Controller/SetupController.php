<?php

namespace App\Controller;

use App\Service\Database;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class SetupController extends AbstractController
{
    public function __construct(private Database $db) {}

    #[Route('/api/setup', methods: ['POST'])]
    public function seed(): JsonResponse
    {
        $posts = [
            ['Elden Ring vaut-il le coup en 2024 ?', 'Un des meilleurs souls-like jamais créés. La map ouverte change tout.', 'GamerPro42', 'RPG', 15],
            ['Build optimal pour débuter Baldur\'s Gate 3', 'Je conseille un Paladin Half-Elf pour les débutants, robuste et polyvalent.', 'DungeonMaster', 'RPG', 22],
            ['CS2 vs Valorant : lequel choisir ?', 'CS2 pour les puristes du FPS, Valorant si tu aimes les capacités spéciales.', 'HeadshotKing', 'FPS', 18],
            ['Les meilleurs jeux indé de 2024', 'Hades 2, Balatro... l\'indé cartonne cette année !', 'IndieLovers', 'Indie', 31],
            ['Problème de lag sur Fortnite', 'Essaie de baisser les paramètres graphiques et vérifie ta connexion.', 'TechSupport99', 'FPS', 5],
        ];
        $now = date('Y-m-d H:i:s');
        foreach ($posts as [$title, $content, $author, $category, $votes]) {
            $this->db->execute(
                'INSERT INTO post (title, content, author, category, votes, created_at) VALUES (:t, :c, :a, :cat, :v, :now)',
                [':t' => $title, ':c' => $content, ':a' => $author, ':cat' => $category, ':v' => $votes, ':now' => $now]
            );
            $postId = $this->db->lastInsertId();
            $this->db->execute(
                'INSERT INTO comment (post_id, content, author, created_at) VALUES (:pid, :c, :a, :now)',
                [':pid' => $postId, ':c' => 'Super post, merci !', ':a' => 'RandomGamer', ':now' => $now]
            );
        }
        return $this->json(['message' => 'Base de données initialisée !']);
    }
}
