<?php
namespace App\DAO;

use App\Entity\Post;
use PDO;

class PostDAO
{
    private const SELECT_POST = 'SELECT p.*, u.username FROM posts p
                                 JOIN users u ON u.id = p.author_id';

    public function __construct(private PDO $db) {}

    public function latest(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare(self::SELECT_POST .
            ' ORDER BY p.created_at DESC, p.id DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([Post::class, 'hydrateFromDatabase'], $stmt->fetchAll());
    }

    public function findById(int $id): ?Post
    {
        $stmt = $this->db->prepare(self::SELECT_POST . ' WHERE p.id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? Post::hydrateFromDatabase($row) : null;
    }

    public function create(int $authorId, array $fields): int
    {
        $stmt = $this->db->prepare('INSERT INTO posts (author_id, title, category, content)
                                   VALUES (:author_id, :title, :category, :content)');
        $stmt->execute(['author_id' => $authorId] + $fields);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $authorId, array $fields): bool
    {
        $stmt = $this->db->prepare('UPDATE posts
            SET title = :title, category = :category, content = :content
            WHERE id = :id AND author_id = :author_id');
        $stmt->execute(['id' => $id, 'author_id' => $authorId] + $fields);
        // MySQL also reports zero changes when the submitted values are identical.
        return $stmt->rowCount() > 0 || $this->findById($id)?->belongsTo($authorId);
    }

    public function delete(int $id, int $authorId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = :id AND author_id = :author_id');
        $stmt->execute(['id' => $id, 'author_id' => $authorId]);
        return $stmt->rowCount() === 1;
    }
}
