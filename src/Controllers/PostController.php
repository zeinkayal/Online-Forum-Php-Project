<?php
namespace App\Controllers;

use App\Entity\Post;
use App\Services\PostService;
use InvalidArgumentException;
use PDOException;

class PostController
{
    private ?int $userId;

    public function __construct(private PostService $posts)
    {
        $this->userId = $_SESSION['user_id'] ?? null;
    }

    public function handle(string $path, string $method): void
    {
        $writing = in_array($path, ['/posts/create', '/posts/edit', '/posts/delete'], true);
        if ($method !== 'GET' && !($writing && $method === 'POST')) {
            header('Allow: ' . ($writing ? 'GET, POST' : 'GET'));
            $this->error(405, 'This request method is not supported.');
            return;
        }
        if ($writing && !$this->userId) {
            header('Location: /login', true, 303);
            return;
        }
        if ($writing) {
            $_SESSION['post_csrf'] ??= bin2hex(random_bytes(32));
            $token = $_POST['csrf'] ?? null;
            if ($method === 'POST' && (!is_string($token) || !hash_equals($_SESSION['post_csrf'], $token))) {
                $this->error(403, 'The form has expired. Please reopen it and try again.');
                return;
            }
        }

        try {
            if ($path === '/posts') {
                $page = $this->positiveInt($_GET['page'] ?? 1);
                if (!$page) {
                    $this->error(404, 'Page not found.');
                    return;
                }
                [$posts, $hasMore] = $this->posts->page($page);
                $this->render('index', 'Community posts', compact('posts', 'page', 'hasMore'));
                return;
            }
            if ($path === '/posts/create') {
                $this->editor(null, $method);
                return;
            }

            $id = $this->positiveInt($_GET['id'] ?? null);
            $post = $id ? $this->posts->find($id) : null;
            if (!$post) {
                $this->error(404, 'Post not found.');
            } elseif ($path === '/posts/show') {
                $this->render('show', $post->title, compact('post'));
            } elseif (!$post->belongsTo($this->userId)) {
                $this->error(403, 'Only the author can edit or delete this post.');
            } elseif ($path === '/posts/edit') {
                $this->editor($post, $method);
            } elseif ($path === '/posts/delete' && $method === 'GET') {
                $this->render('delete', 'Delete post', compact('post'));
            } elseif ($path === '/posts/delete' && $this->posts->delete($this->userId, $post)) {
                $this->redirect('/posts', 'Post deleted.');
            } else {
                $this->error(404, 'Post not found.');
            }
        } catch (PDOException $e) {
            $this->error(500, 'Posts are unavailable right now. Please try again later.');
        }
    }

    private function positiveInt(mixed $value): ?int
    {
        return filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]) ?: null;
    }

    private function editor(?Post $post, string $method): void
    {
        $fields = [
            'title' => $post?->title ?? '',
            'category' => $post?->category ?? 'general',
            'content' => $post?->content ?? '',
        ];
        $error = null;
        if ($method === 'POST') {
            foreach ($fields as $key => $value) {
                $fields[$key] = is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
            }
            try {
                $id = $this->posts->save($this->userId, $post, $fields);
                if (!$id) {
                    $this->error(404, 'This post is no longer available.');
                    return;
                }
                $this->redirect('/posts/show?id=' . $id, $post ? 'Post updated.' : 'Post published.');
                return;
            } catch (InvalidArgumentException $e) {
                http_response_code(422);
                $error = $e->getMessage();
            } catch (PDOException $e) {
                http_response_code(500);
                $error = 'Could not save your post. Please try again.';
            }
        }
        $this->render('form', $post ? 'Edit post' : 'Create post', compact('post', 'fields', 'error'));
    }

    private function redirect(string $url, string $message): void
    {
        $_SESSION['post_success'] = $message;
        header('Location: ' . $url, true, 303);
    }

    private function error(int $status, string $message): void
    {
        http_response_code($status);
        $this->render('error', 'Posts', compact('message'));
    }

    private function render(string $view, string $title, array $data): void
    {
        $userId = $this->userId;
        $escape = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../../Views/posts/layout.php';
    }
}
