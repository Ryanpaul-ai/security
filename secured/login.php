<?php
session_start();
require_once "db_login.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    header("Location: index.php?error=empty");
    exit();
}

$stmt = $conn->prepare(
    "SELECT id, username, password
     FROM users
     WHERE username = ?
     LIMIT 1"
);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["authenticated"] = true;
        $_SESSION["environment"] = "secured";
        $_SESSION["username"] = $user["username"];

        $stmt->close();
        header("Location: comment.php");
        exit();
    }
}

$stmt->close();
header("Location: index.php?error=invalid");
exit();
?>
