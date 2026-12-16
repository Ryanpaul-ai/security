<?php
session_start();

if (
    empty($_SESSION["authenticated"]) ||
    ($_SESSION["environment"] ?? "") !== "unsecured"
) {
    header("Location: index.php");
    exit();
}

require_once "db_comment.php";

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

    $safe_username = $conn->real_escape_string($username);
    $safe_comment = $conn->real_escape_string($comment);

    $sql = "INSERT INTO comments (username, comment)
            VALUES ('$safe_username', '$safe_comment')";

    $conn->query($sql);

    header("Location: comment.php");
    exit();
}

$sql = "SELECT id, username, comment, created_at
        FROM comments
        ORDER BY id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsecured Comment Section</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="comment.css">
</head>
<body>

<main class="container">

    <div class="top-links">
        <span>
            Logged in as:
            <?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") ?>
        </span>
        <a href="logout.php">Logout</a>
    </div>

    <h1>Unsecured Comment Section</h1>
    <p class="subtitle">Comment Section Security Demonstration</p>

    <span class="status">UNSECURED VERSION</span>

    <section class="card">
        <h2>Post a Comment</h2>

        <form action="comment.php" method="POST">
            <label for="comment">Comment</label>

            <textarea
                id="comment"
                name="comment"
                maxlength="2000"
                placeholder="Write your comment here..."
                required
            ></textarea>

            <button type="submit">Post Comment</button>
        </form>
    </section>

    <section class="comments-section">
        <h2>Comments</h2>

        <?php while ($row = $result->fetch_assoc()): ?>
            <article class="comment-card">

                <strong>
                    <?= htmlspecialchars($row["username"], ENT_QUOTES, "UTF-8") ?>
                </strong>

                <!-- INTENTIONALLY VULNERABLE: raw comment output -->
                <p><?= nl2br($row["comment"]) ?></p>

                <small>
                    <?= htmlspecialchars($row["created_at"], ENT_QUOTES, "UTF-8") ?>
                </small>

            </article>
        <?php endwhile; ?>

    </section>

</main>

</body>
</html>
