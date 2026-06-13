<?php

$host = getenv("DB_HOST");
$user = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$dbname = getenv("DB_NAME");
$port = getenv("DB_PORT");

if (!$host || !$user || !$password || !$dbname || !$port) {
    die("Database environment variables are missing.");
}

$database = new mysqli($host, $user, $password, $dbname, (int)$port);

if ($database->connect_error) {
    die("Connection failed: " . $database->connect_error);
}

$database->set_charset("utf8mb4");

?>