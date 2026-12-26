<?php
use App\Entity\Post;
$preview = $view === 'index';
?>
<article class="hero">
    <div class="post-meta">
        <span class="category"><?= $escape(Post::CATEGORIES[$post->category] ?? $post->category) ?></span>
        <span>By <bdi><?= $escape($post->username) ?></bdi></span>
        <time datetime="<?= $post->createdAt->format('Y-m-d\TH:i:s') ?>">
            <?= $post->createdAt->format('M j, Y · H:i') ?>
        </time>
        <?php if ($post->updatedAt > $post->createdAt): ?>
            <span>Edited <?= $post->updatedAt->format('M j, Y · H:i') ?></span>
        <?php endif; ?>
    </div>
    <h2 dir="auto">
        <?php if ($preview): ?>
            <a href="/posts/show?id=<?= $post->id ?>"><?= $escape($post->title) ?></a>
        <?php else: ?>
            <?= $escape($post->title) ?>
        <?php endif; ?>
    </h2>
    <?php if ($preview): ?>
        <p dir="auto"><?= $escape(mb_strimwidth($post->content, 0, 250, '…', 'UTF-8')) ?></p>
    <?php else: ?>
        <div class="post-content" dir="auto"><?= $escape($post->content) ?></div>
    <?php endif; ?>
    <?php if ($preview || $post->belongsTo($userId)): ?>
        <div class="post-actions">
            <?php if ($preview): ?>
                <a class="read-post" href="/posts/show?id=<?= $post->id ?>">Read post →</a>
            <?php endif; ?>
            <?php if ($post->belongsTo($userId)): ?>
                <a href="/posts/edit?id=<?= $post->id ?>">Edit</a>
                <a class="danger" href="/posts/delete?id=<?= $post->id ?>">Delete</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</article>
