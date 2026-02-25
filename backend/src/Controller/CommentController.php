<?php

namespace App\Controller;

use App\Service\Database;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommentController extends AbstractController
{
    public function __construct(private Database $db) {}

    #[Route('/api/posts/{postId}/comments', methods: ['POST'])]
    public function create(int $postId, Request $request): JsonResponse
    {
        $posts = $this->db->query('SELECT id FROM post WHERE id = :id', [':id' => $postId]);
        if (!$posts) {
            return $this->json(['error' => 'Post not found'], Response::HTTP_NOT_FOUND);
        }
        $data = json_decode($request->getContent(), true);
        $now = date('Y-m-d H:i:s');
        $this->db->execute(
            'INSERT INTO comment (post_id, content, author, created_at) VALUES (:postId, :content, :author, :now)',
            [':postId' => $postId, ':content' => $data['content'], ':author' => $data['author'], ':now' => $now]
        );
        $id = $this->db->lastInsertId();
        $c = $this->db->query('SELECT * FROM comment WHERE id = :id', [':id' => $id])[0];
        return $this->json([
            'id'        => (int)$c['id'],
            'content'   => $c['content'],
            'author'    => $c['author'],
            'createdAt' => $c['created_at'],
            'postId'    => (int)$c['post_id'],
        ], Response::HTTP_CREATED);
    }
}
