<?php
require_once "database.php";
require_once "functions.php";

$id = validateId($_GET["id"] ?? null);
if ($id === false) {
    http_response_code(400);
    exit("Identifiant absent ou invalide.");
}

$student = findStudent($pdo, $id);
if ($student === false) {
    http_response_code(404);
    exit("Aucun étudiant ne correspond à cet identifiant.");
}

$data = [
    "code" => $student["code"], "lastname" => $student["lastname"],
    "firstname" => $student["firstname"], "email" => $student["email"],
    "program" => $student["program"], "grade" => $student["grade"],
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = getStudentFormData();
    $errors = validateStudent($data);
    if (empty($errors)) {
        $errors = checkDuplicates($pdo, $data["code"], $data["email"], $id);
    }
    if (empty($errors)) {
        $sql = "UPDATE students
                SET code = :code, firstname = :firstname, lastname = :lastname,
                    email = :email, program = :program, grade = :grade
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":code" => $data["code"], ":firstname" => $data["firstname"],
            ":lastname" => $data["lastname"], ":email" => $data["email"],
            ":program" => $data["program"], ":grade" => $data["grade"],
            ":id" => $id,
        ]);
        header("Location: index.php");
        exit;
    }
}

renderHeader("Modifier un étudiant", "index.php");
echo "<h1>Modifier l'étudiant " . e($student["code"]) . "</h1>";
renderStudentForm($data, $errors, "Enregistrer les modifications", "student.php?id=" . (int)$id);
renderFooter();