<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lebanese Software Engineers Forum</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <h1>🇱🇧 Lebanese Software Engineers</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/posts">Posts</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <span ">
                    Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Developer') ?>
                </span>
                <a href="/logout">Logout</a>
            <?php else: ?>
                <a href="/login" style="margin-right: 15px;">Login</a>
                <a href="/register">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h2>Welcome to the Software Engineering Community in Lebanon</h2>
        </section>
    </main>
</body>
</html>