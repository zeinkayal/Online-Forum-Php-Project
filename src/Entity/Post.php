<?php
namespace App\Entity;

use DateTimeImmutable;

class Post
{
    public const CATEGORIES = [
        'general' => 'General',
        'article' => 'Article',
        'research' => 'Research',
        'job' => 'Job opportunity',
        'internship' => 'Internship opportunity',
    ];

    public function __construct(
        public int $id,
        public int $authorId,
        public string $username,
        public string $title,
        public string $content,
        public string $category,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt
    ) {}

    public static function hydrateFromDatabase(array $row): self
    {
        return new self(
            $row['id'], $row['author_id'], $row['username'], $row['title'],
            $row['content'], $row['category'],
            new DateTimeImmutable($row['created_at']),
            new DateTimeImmutable($row['updated_at'])
        );
    }

    public function belongsTo(?int $userId): bool
    {
        return $this->authorId === $userId;
    }
}
