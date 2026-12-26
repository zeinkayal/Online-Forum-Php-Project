<?php
namespace App\Services;

use App\DAO\PostDAO;
use App\Entity\Post;
use InvalidArgumentException;

class PostService
{
    public const TITLE_LIMIT = 200;
    public const CONTENT_LIMIT = 15000;
    private const PAGE_SIZE = 10;

    public function __construct(private PostDAO $posts) {}

    public function page(int $page): array
    {
        $posts = $this->posts->latest(self::PAGE_SIZE + 1, ($page - 1) * self::PAGE_SIZE);
        $hasMore = count($posts) > self::PAGE_SIZE;
        return [array_slice($posts, 0, self::PAGE_SIZE), $hasMore];
    }

    public function find(int $id): ?Post
    {
        return $this->posts->findById($id);
    }

    public function save(int $authorId, ?Post $post, array $fields): ?int
    {
        if ($post && !$post->belongsTo($authorId)) {
            return null;
        }

        $title = trim($fields['title']);
        $content = trim(str_replace(["\r\n", "\r"], "\n", $fields['content']));
        $category = $fields['category'];
        if (!preg_match('/\S/u', $title) || mb_strlen($title, 'UTF-8') > self::TITLE_LIMIT
            || strpbrk($title, "\r\n") !== false) {
            throw new InvalidArgumentException('Enter a single-line title of 1–200 characters.');
        }
        if (!isset(Post::CATEGORIES[$category])) {
            throw new InvalidArgumentException('Choose a category from the list.');
        }
        if (!preg_match('/\S/u', $content) || mb_strlen($content, 'UTF-8') > self::CONTENT_LIMIT) {
            throw new InvalidArgumentException('Enter post content of 1–15,000 characters.');
        }

        $data = compact('title', 'category', 'content');
        if (!$post) {
            return $this->posts->create($authorId, $data);
        }
        return $this->posts->update($post->id, $authorId, $data) ? $post->id : null;
    }

    public function delete(int $authorId, Post $post): bool
    {
        return $post->belongsTo($authorId) && $this->posts->delete($post->id, $authorId);
    }
}
