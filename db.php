<?php
/*
 * Database connection.
 *
 * LOCAL:
 *   DB_HOST=localhost
 *   DB_USERNAME=root
 *   DB_PASSWORD=
 *   DB_DATABASE=task_manager
 *
 * AZURE:
 *   Set these values in App Service > Environment variables.
 *   Do NOT put the Azure password in this file or in GitHub.
 */

$host = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USERNAME") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$database = getenv("DB_DATABASE") ?: "task_manager";
$port = (int)(getenv("DB_PORT") ?: 3306);

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Database connection failed. Please check your database settings.");
}

$conn->set_charset("utf8mb4");
?>
