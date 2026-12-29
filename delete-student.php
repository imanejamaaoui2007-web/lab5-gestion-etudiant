<?php
require_once "database.php";
require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Méthode non autorisée : la suppression doit être effectuée avec POST.");
}

$id = validateId($_POST["id"] ?? null);
if ($id === false) {
    http_response_code(400);
    exit("Identifiant absent ou invalide.");
}

$stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
$stmt->execute([":id" => $id]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    exit("Aucun étudiant ne correspond à cet identifiant.");
}

header("Location: index.php");
exit;