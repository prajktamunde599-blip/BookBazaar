<?php
define('DB_SERVER', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bookbazaar');
define('DB_PORT', 3306);

$con = mysqli_connect(
    DB_SERVER,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT
);

if (!$con) {
    die("Database connection failed.");
}
?>