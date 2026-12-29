<?php
require_once "database.php";
require_once "functions.php";

$keyword = trim($_GET["keyword"] ?? "");
$program = $_GET["program"] ?? "";
$result  = $_GET["result"] ?? "";

if (!in_array($program, ["GI", "ISITW"], true)) $program = "";
if (!in_array($result, ["admis", "non-admis"], true)) $result = "";

$sql = "SELECT * FROM students WHERE 1 = 1";
$params = [];

if ($keyword !== "") {
    $sql .= " AND (firstname LIKE :firstname OR lastname LIKE :lastname OR code LIKE :code)";
    $pattern = "%" . $keyword . "%";
    $params[":firstname"] = $pattern;
    $params[":lastname"]  = $pattern;
    $params[":code"]      = $pattern;
}
if ($program !== "") {
    $sql .= " AND program = :program";
    $params[":program"] = $program;
}
if ($result === "admis") $sql .= " AND grade >= 10";
elseif ($result === "non-admis") $sql .= " AND grade < 10";

$sql .= " ORDER BY lastname ASC, firstname ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

renderHeader("Liste des étudiants", "index.php");
?>
<h1>Liste des étudiants</h1>

<form method="get" class="card filter-form">
    <label>Nom, prénom ou code
        <input type="text" name="keyword" placeholder="Exemple : Amine" value="<?= e($keyword) ?>">
    </label>
    <label>Filière
        <select name="program">
            <option value="">Toutes</option>
            <option value="GI" <?= $program === "GI" ? "selected" : "" ?>>GI</option>
            <option value="ISITW" <?= $program === "ISITW" ? "selected" : "" ?>>ISITW</option>
        </select>
    </label>
    <label>Résultat
        <select name="result">
            <option value="">Tous</option>
            <option value="admis" <?= $result === "admis" ? "selected" : "" ?>>Admis</option>
            <option value="non-admis" <?= $result === "non-admis" ? "selected" : "" ?>>Non admis</option>
        </select>
    </label>
    <div class="filter-actions">
        <button type="submit" class="btn-primary">Rechercher</button>
        <a href="index.php" class="btn-secondary">Réinitialiser</a>
    </div>
</form>

<p><strong><?= count($students) ?></strong> étudiant(s) trouvé(s)</p>

<?php if (empty($students)): ?>
    <p>Aucun étudiant ne correspond aux critères de recherche.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Code</th><th>Nom et prénom</th><th>Filière</th>
                <th>Moyenne</th><th>Résultat</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($students as $student): ?>
            <?php $res = getResult((float)$student["grade"]); ?>
            <tr>
                <td><?= e($student["code"]) ?></td>
                <td><?= e($student["lastname"] . " " . $student["firstname"]) ?></td>
                <td><?= e($student["program"]) ?></td>
                <td><?= number_format((float)$student["grade"], 2, ",", " ") ?></td>
                <td><span class="<?= $res === "Admis" ? "badge-success" : "badge-danger" ?>"><?= e($res) ?></span></td>
                <td class="actions">
                    <a href="student.php?id=<?= (int)$student["id"] ?>" class="btn-secondary">Consulter</a>
                    <a href="edit-student.php?id=<?= (int)$student["id"] ?>" class="btn-secondary">Modifier</a>
                    <form method="post" action="delete-student.php" class="inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                        <input type="hidden" name="id" value="<?= (int)$student["id"] ?>">
                        <button type="submit" class="btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php renderFooter(); ?>