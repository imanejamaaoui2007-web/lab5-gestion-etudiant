<?php
$host     = "localhost";
$dbname   = "gestion_etudiants";
$username = "root";
$password = "";
$charset  = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    error_log("Erreur PDO : " . $e->getMessage());
    die("Erreur : impossible de se connecter à la base de données.");
}