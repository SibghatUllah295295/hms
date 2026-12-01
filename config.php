<?php
// Database configuration for the HMS demo project.
$db_host = 'localhost';
$db_name = 'my_db';
$db_user = 'my_user';
$db_pass = 'my_password';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    error_log('HMS database connection error: ' . $e->getMessage());
    exit('Database connection failed. Check config.php and confirm database setup is complete.');
}
