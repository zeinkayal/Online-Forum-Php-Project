<div class="post-bar">
    <h2>Community posts</h2>
    <?php if ($userId): ?>
        <a class="primary" href="/posts/create">Create post</a>
    <?php else: ?>
        <a href="/login">Log in to publish</a>
    <?php endif; ?>
</div>

<?php if (!$posts): ?>
    <section class="hero">
        <h2><?= $page === 1 ? 'No posts yet' : 'No more posts' ?></h2>
        <?php if ($page === 1): ?>
            <p>Share a project, an article, or an opportunity with the community.</p>
        <?php else: ?>
            <a href="/posts">Back to the latest posts</a>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php foreach ($posts as $post): ?>
    <?php require __DIR__ . '/show.php'; ?>
<?php endforeach; ?>

<nav aria-label="Post pages">
    <?php if ($page > 1): ?>
        <a href="/posts?page=<?= $page - 1 ?>">← Newer posts</a>
    <?php endif; ?>
    <?php if ($hasMore): ?>
        <a href="/posts?page=<?= $page + 1 ?>">Older posts →</a>
    <?php endif; ?>
</nav>
