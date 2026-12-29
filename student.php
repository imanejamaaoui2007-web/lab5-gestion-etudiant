<?php
require_once "database.php";
require_once "functions.php";

$id = validateId($_GET["id"] ?? null);
$error = null;
$student = null;

if ($id === false) {
    http_response_code(400);
    $error = "Identifiant absent ou invalide.";
} else {
    $student = findStudent($pdo, $id);
    if ($student === false) {
        http_response_code(404);
        $error = "Aucun étudiant ne correspond à cet identifiant.";
    } else {
        http_response_code(200);
    }
}

renderHeader("Fiche individuelle", "index.php");
echo "<h1>Fiche individuelle</h1>";

if ($error): ?>
    <div class="alert-error"><?= e($error) ?></div>
    <a href="index.php" class="btn-secondary">Retour à la liste</a>
<?php else:
    $res = getResult((float)$student["grade"]); ?>
    <div class="card">
        <h2><?= e($student["firstname"] . " " . $student["lastname"]) ?> <span class="badge"><?= e($student["code"]) ?></span></h2>
        <p><strong>Filière :</strong> <?= e($student["program"]) ?></p>
        <p><strong>Email :</strong> <?= e($student["email"]) ?></p>
        <p><strong>Moyenne :</strong> <?= number_format((float)$student["grade"], 2, ",", " ") ?> / 20</p>
        <p><strong>Résultat :</strong> <span class="<?= $res === "Admis" ? "badge-success" : "badge-danger" ?>"><?= e($res) ?></span></p>
        <div class="form-actions">
            <a href="edit-student.php?id=<?= (int)$student["id"] ?>" class="btn-primary">Modifier les informations</a>
            <a href="index.php" class="btn-secondary">Retour à la liste</a>
        </div>
    </div>
<?php endif;
renderFooter();