<?php
session_start();
if (!empty($_SESSION["authenticated"]) && $_SESSION["environment"] === "unsecured") {
    header("Location: comment.php");
    exit();
}
$error = $_GET["error"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsecured Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="login-container">
    <section class="login-card">
        <h1>Welcome Back</h1>
        <p class="subtitle">Login to access the unsecured demonstration.</p>
        <span class="status">UNSECURED VERSION</span>
        <?php if ($error === "invalid"): ?>
            <p role="alert">Invalid username or password.</p>
        <?php elseif ($error === "empty"): ?>
            <p role="alert">Username and password are required.</p>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   placeholder="Enter your username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Enter your password" required>
            <button type="submit">Login</button>
        </form>
    </section>
</main>
</body>
</html>
