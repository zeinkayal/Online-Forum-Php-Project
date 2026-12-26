<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?> - Lebanese Software Engineers Forum</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/posts.css">
</head>
<body>
    <header>
        <h1>🇱🇧 Lebanese Software Engineers</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/posts" <?= $view === 'index' ? 'aria-current="page"' : '' ?>>Posts</a>
            <?php if ($userId): ?>
                <span>Welcome, <?= $escape($_SESSION['username'] ?? 'Developer') ?></span>
                <a href="/logout">Logout</a>
            <?php else: ?>
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <?php if ($view !== 'index'): ?>
            <a class="back" href="/posts">← All posts</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['post_success'])): ?>
            <p role="status" class="success"><?= $escape($_SESSION['post_success']) ?></p>
            <?php unset($_SESSION['post_success']); ?>
        <?php endif; ?>
        <?php if ($view === 'error'): ?>
            <p role="alert" class="alert error"><?= $escape($message) ?></p>
        <?php else: ?>
            <?php require __DIR__ . '/' . $view . '.php'; ?>
        <?php endif; ?>
    </main>
</body>
</html>
