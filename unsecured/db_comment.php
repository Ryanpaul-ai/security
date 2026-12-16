<?php
$db_host = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = "comment_lab_unsecured";
$db_port = 3308;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log("Comment database connection failed: " . $e->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}
?>
