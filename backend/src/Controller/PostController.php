<?php

namespace App\Controller;

use App\Service\Database;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PostController extends AbstractController
{
    public function __construct(private Database $db) {}

    #[Route('/api/posts', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        $category = $request->query->get('category');
        if ($category) {
            $posts = $this->db->query(
                'SELECT p.id, p.title, p.content, p.author, p.category, p.votes, p.created_at,
                 (SELECT COUNT(*) FROM comment WHERE post_id = p.id) as comments_count
                 FROM post p WHERE p.category = :cat ORDER BY p.votes DESC',
                [':cat' => $category]
            );
        } else {
            $posts = $this->db->query(
                'SELECT p.id, p.title, p.content, p.author, p.category, p.votes, p.created_at,
                 (SELECT COUNT(*) FROM comment WHERE post_id = p.id) as comments_count
                 FROM post p ORDER BY p.votes DESC'
            );
        }
        return $this->json(array_map($this->formatPost(...), $posts));
    }

    #[Route('/api/posts', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['title']) || empty($data['content']) || empty($data['author']) || empty($data['category'])) {
            return $this->json(['error' => 'Champs manquants'], Response::HTTP_BAD_REQUEST);
        }

        $now = date('Y-m-d H:i:s');
        $this->db->execute(
            'INSERT INTO post (title, content, author, category, votes, created_at) VALUES (:title, :content, :author, :category, 0, :now)',
            [':title' => $data['title'], ':content' => $data['content'], ':author' => $data['author'], ':category' => $data['category'], ':now' => $now]
        );
        $id = $this->db->lastInsertId();
        $post = $this->db->query(
            'SELECT p.id, p.title, p.content, p.author, p.category, p.votes, p.created_at, 0 as comments_count FROM post p WHERE p.id = :id',
            [':id' => $id]
        );
        return $this->json($this->formatPost($post[0]), Response::HTTP_CREATED);
    }

    #[Route('/api/posts/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $posts = $this->db->query(
            'SELECT p.id, p.title, p.content, p.author, p.category, p.votes, p.created_at,
             (SELECT COUNT(*) FROM comment WHERE post_id = p.id) as comments_count
             FROM post p WHERE p.id = :id',
            [':id' => $id]
        );
        if (!$posts) {
            return $this->json(['error' => 'Not found'], Response::HTTP_NOT_FOUND);
        }
        $post = $this->formatPost($posts[0]);
        $post['comments'] = array_map(
            $this->formatComment(...),
            $this->db->query('SELECT * FROM comment WHERE post_id = :id ORDER BY created_at ASC', [':id' => $id])
        );
        return $this->json($post);
    }

    #[Route('/api/posts/{id}/vote', methods: ['POST'])]
    public function vote(int $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $delta = ($data['direction'] ?? 'up') === 'up' ? 1 : -1;
        $this->db->execute('UPDATE post SET votes = votes + :delta WHERE id = :id', [':delta' => $delta, ':id' => $id]);
        $post = $this->db->query('SELECT votes FROM post WHERE id = :id', [':id' => $id]);
        return $this->json(['votes' => (int)$post[0]['votes']]);
    }

    #[Route('/api/posts/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $this->db->execute('DELETE FROM post WHERE id = :id', [':id' => $id]);
        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    private function formatPost(array $p): array
    {
        return [
            'id'            => (int)$p['id'],
            'title'         => $p['title'],
            'content'       => $p['content'],
            'author'        => $p['author'],
            'category'      => $p['category'],
            'votes'         => (int)$p['votes'],
            'createdAt'     => $p['created_at'],
            'commentsCount' => (int)($p['comments_count'] ?? 0),
        ];
    }

    private function formatComment(array $c): array
    {
        return [
            'id'        => (int)$c['id'],
            'content'   => $c['content'],
            'author'    => $c['author'],
            'createdAt' => $c['created_at'],
            'postId'    => (int)$c['post_id'],
        ];
    }
}
