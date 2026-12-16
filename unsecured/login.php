
<?php
session_start();
require_once "db_login.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    header("Location: index.php?error=empty");
    exit();
}

$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

$result = $conn->query($sql);

if (!$result) {
    die("SQL Error: " . $conn->error);
}

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    session_regenerate_id(true);

    $_SESSION["authenticated"] = true;
    $_SESSION["environment"] = "unsecured";
    $_SESSION["username"] = $user["username"] ?? $username;

    header("Location: comment.php");
    exit();
}

header("Location: index.php?error=invalid");
exit();
?>
