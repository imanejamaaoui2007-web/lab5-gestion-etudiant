<?php
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function getResult(float $grade): string {
    return $grade >= 10 ? "Admis" : "Non admis";
}

function validateId($value) {
    return filter_var($value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
}

function findStudent(PDO $pdo, int $id) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
    $stmt->execute([":id" => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getStudentFormData(): array {
    return [
        "code"      => trim($_POST["code"] ?? ""),
        "lastname"  => trim($_POST["lastname"] ?? ""),
        "firstname" => trim($_POST["firstname"] ?? ""),
        "email"     => trim($_POST["email"] ?? ""),
        "program"   => trim($_POST["program"] ?? ""),
        "grade"     => str_replace(",", ".", trim($_POST["grade"] ?? "")),
    ];
}

function validateStudent(array $data): array {
    $errors = [];

    if ($data["code"] === "") $errors["code"] = "Le code est obligatoire.";
    elseif (mb_strlen($data["code"]) > 20) $errors["code"] = "Le code ne doit pas dépasser 20 caractères.";

    if ($data["lastname"] === "") $errors["lastname"] = "Le nom est obligatoire.";
    elseif (mb_strlen($data["lastname"]) > 50) $errors["lastname"] = "Le nom ne doit pas dépasser 50 caractères.";

    if ($data["firstname"] === "") $errors["firstname"] = "Le prénom est obligatoire.";
    elseif (mb_strlen($data["firstname"]) > 50) $errors["firstname"] = "Le prénom ne doit pas dépasser 50 caractères.";

    if ($data["email"] === "") $errors["email"] = "L'email est obligatoire.";
    elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors["email"] = "L'adresse email n'est pas valide.";
    elseif (mb_strlen($data["email"]) > 100) $errors["email"] = "L'email ne doit pas dépasser 100 caractères.";

    if (!in_array($data["program"], ["GI", "ISITW"], true)) {
        $errors["program"] = "Veuillez choisir une filière valide (GI ou ISITW).";
    }

    if ($data["grade"] === "") $errors["grade"] = "La moyenne est obligatoire.";
    elseif (!is_numeric($data["grade"])) $errors["grade"] = "La moyenne doit être un nombre.";
    elseif ($data["grade"] < 0 || $data["grade"] > 20) $errors["grade"] = "La moyenne doit être comprise entre 0 et 20.";
    elseif (!preg_match('/^\d{1,2}(\.\d{1,2})?$/', (string)$data["grade"])) {
        $errors["grade"] = "La moyenne doit comporter au maximum deux décimales.";
    }

    return $errors;
}

function checkDuplicates(PDO $pdo, string $code, string $email, int $excludeId = 0): array {
    $errors = [];
    $stmt = $pdo->prepare("SELECT code, email FROM students WHERE (code = :code OR email = :email) AND id <> :id");
    $stmt->execute([":code" => $code, ":email" => $email, ":id" => $excludeId]);

    foreach ($stmt->fetchAll() as $row) {
        if (strcasecmp($row["code"], $code) === 0) $errors["code"] = "Ce code étudiant est déjà utilisé.";
        if (strcasecmp($row["email"], $email) === 0) $errors["email"] = "Cette adresse email est déjà utilisée.";
    }
    return $errors;
}

function renderHeader(string $title, string $active = ""): void {
    $links = [
        "index.php"       => "Liste des étudiants",
        "add-student.php" => "Inscription",
        "dashboard.php"   => "Tableau de bord",
    ];
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?= e($title) ?> — Gestion des étudiants</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <header class="topbar">
        <div class="brand">Gestion des étudiants</div>
        <nav>
            <?php foreach ($links as $href => $label): ?>
                <a href="<?= e($href) ?>" class="<?= $href === $active ? "active" : "" ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main class="container">
    <?php
}

function renderFooter(): void {
    ?>
    </main>
    <footer class="footer">LAB 5 — Développement Back-End — EST Sidi Bennour</footer>
    </body>
    </html>
    <?php
}

function renderStudentForm(array $data, array $errors, string $submitLabel, string $cancelHref = "index.php"): void {
    if (!empty($errors)): ?>
        <div class="alert-error">
            <strong>Le formulaire contient des erreurs :</strong>
            <ul>
                <?php foreach ($errors as $msg): ?>
                    <li><?= e($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" class="card form-card">
        <label>Code
            <input type="text" name="code" maxlength="20" value="<?= e((string)($data["code"] ?? "")) ?>" class="<?= isset($errors["code"]) ? "input-error" : "" ?>">
        </label>
        <label>Nom
            <input type="text" name="lastname" maxlength="50" value="<?= e((string)($data["lastname"] ?? "")) ?>" class="<?= isset($errors["lastname"]) ? "input-error" : "" ?>">
        </label>
        <label>Prénom
            <input type="text" name="firstname" maxlength="50" value="<?= e((string)($data["firstname"] ?? "")) ?>" class="<?= isset($errors["firstname"]) ? "input-error" : "" ?>">
        </label>
        <label>Email
            <input type="email" name="email" maxlength="100" value="<?= e((string)($data["email"] ?? "")) ?>" class="<?= isset($errors["email"]) ? "input-error" : "" ?>">
        </label>
        <label>Filière
            <select name="program" class="<?= isset($errors["program"]) ? "input-error" : "" ?>">
                <option value="">-- Choisir --</option>
                <option value="GI" <?= ($data["program"] ?? "") === "GI" ? "selected" : "" ?>>GI</option>
                <option value="ISITW" <?= ($data["program"] ?? "") === "ISITW" ? "selected" : "" ?>>ISITW</option>
            </select>
        </label>
        <label>Moyenne (/20)
            <input type="number" name="grade" min="0" max="20" step="0.01" value="<?= e((string)($data["grade"] ?? "")) ?>" class="<?= isset($errors["grade"]) ? "input-error" : "" ?>">
        </label>
        <div class="form-actions">
            <button type="submit" class="btn-primary"><?= e($submitLabel) ?></button>
            <a href="<?= e($cancelHref) ?>" class="btn-secondary">Annuler</a>
        </div>
    </form>
    <?php
}