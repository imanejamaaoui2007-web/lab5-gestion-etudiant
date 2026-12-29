<?php
require_once "database.php";
require_once "functions.php";

$data = ["code" => "", "lastname" => "", "firstname" => "", "email" => "", "program" => "", "grade" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = getStudentFormData();
    $errors = validateStudent($data);
    if (empty($errors)) {
        $errors = checkDuplicates($pdo, $data["code"], $data["email"]);
    }
    if (empty($errors)) {
        $sql = "INSERT INTO students (code, firstname, lastname, email, program, grade)
                VALUES (:code, :firstname, :lastname, :email, :program, :grade)";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":code" => $data["code"], ":firstname" => $data["firstname"],
                ":lastname" => $data["lastname"], ":email" => $data["email"],
                ":program" => $data["program"], ":grade" => $data["grade"],
            ]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors["db"] = $e->getCode() === "23000"
                ? "Ce code ou cet email est déjà utilisé par un autre étudiant."
                : "Une erreur est survenue lors de l'enregistrement.";
        }
    }
}

renderHeader("Inscription", "add-student.php");
echo "<h1>Inscription d'un nouvel étudiant</h1>";
renderStudentForm($data, $errors, "Inscrire l'étudiant");
renderFooter();