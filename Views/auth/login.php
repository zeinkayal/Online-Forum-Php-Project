<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Lebanese Software Engineers Forum</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <main class="auth-container">
        <h1>Login to Your Account</h1>

        <?php if (isset($error)): ?>
            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label><br>
                <input type="email" id="email" name="email">
            </div>

            <div class="form-group">
                <label for="password">Password</label><br>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit">Login</button>
        </form>

        <p\>
            Don't have an account? <a href="/register">Register here</a>
        </p>
    </main>
</body>
</html>