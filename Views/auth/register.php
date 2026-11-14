<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Lebanese Software Engineers Forum</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <main class="auth-container">
        <h1>Join the Community</h1>

        <?php if (isset($error)): ?>
            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="/register" method="POST">
            <div class="form-group">
                <label for="username">Username</label><br>
                <input type="text" id="username" name="username" required style="width: 100%; padding: 8px;">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label><br>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 8px;">
            </div>

            <div class="form-group">
                <label for="password">Password</label><br>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit">Register</button>
        </form>

        <p>
            Already have an account? <a href="/login">Login here</a>
        </p>
    </main>
</body>
</html>