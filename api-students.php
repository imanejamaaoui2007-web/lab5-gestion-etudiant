<?php
require_once "database.php";
require_once "functions.php";

header("Content-Type: application/json; charset=utf-8");

function toApiStudent(array $row): array {
    return [
        "id"        => (int)$row["id"],
        "code"      => $row["code"],
        "firstname" => $row["firstname"],
        "lastname"  => $row["lastname"],
        "program"   => $row["program"],
        "grade"     => (float)$row["grade"],
        "result"    => getResult((float)$row["grade"]),
    ];
}

function sendJson($data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$columns = "id, code, firstname, lastname, program, grade";

if (!isset($_GET["id"])) {
    $rows = $pdo->query("SELECT $columns FROM students ORDER BY id")->fetchAll();
    sendJson(array_map("toApiStudent", $rows));
}

$id = validateId($_GET["id"]);
if ($id === false) {
    sendJson(["error" => "Identifiant invalide"], 400);
}

$stmt = $pdo->prepare("SELECT $columns FROM students WHERE id = :id");
$stmt->execute([":id" => $id]);
$row = $stmt->fetch();

if ($row === false) {
    sendJson(["error" => "Étudiant introuvable"], 404);
}

sendJson(toApiStudent($row));