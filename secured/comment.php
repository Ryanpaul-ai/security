<?php
session_start();
if (empty($_SESSION["authenticated"]) || ($_SESSION["environment"] ?? "") !== "secured") {
    header("Location: index.php");
    exit();
}
require_once "db_comment.php";

function escape_output($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $comment = trim($_POST["comment"] ?? "");
    if ($comment === "") {
        header("Location: comment.php");
        exit();
    }
    if (strlen($comment) > 2000) {
        http_response_code(400);
        exit("Comment is too long.");
    }
    $username = $_SESSION["username"];
    $stmt = $conn->prepare("INSERT INTO comments (username, comment) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $comment);
    $stmt->execute();
    $stmt->close();
    header("Location: comment.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT id, username, comment, created_at FROM comments ORDER BY id DESC"
);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secured Comment Section</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="comment.css">
</head>
<body>
<main class="container">
    <div class="top-links">
        <span>Logged in as: <?= escape_output($_SESSION["username"]) ?></span>
        <a href="logout.php">Logout</a>
    </div>
    <h1>Secured Comment Section</h1>
    <p class="subtitle">Comment Section Security Demonstration</p>
    <span class="status">SECURED VERSION</span>
    <section class="card">
        <h2>Post a Comment</h2>
        <form action="comment.php" method="POST">
            <label for="comment">Comment</label>
            <textarea id="comment" name="comment" maxlength="2000" placeholder="Write your comment here..." required></textarea>
            <button type="submit">Post Comment</button>
        </form>
    </section>
    <section class="comments-section">
        <h2>Comments</h2>
        <?php while ($row = $result->fetch_assoc()): ?>
            <article class="comment-card">
                <strong><?= escape_output($row["username"]) ?></strong>
                <p><?= nl2br(escape_output($row["comment"])) ?></p>
                <small><?= escape_output($row["created_at"]) ?></small>
            </article>
        <?php endwhile; ?>
    </section>
</main>
</body>
</html>
