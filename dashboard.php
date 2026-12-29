<?php
require_once "database.php";
require_once "functions.php";

$students = $pdo->query("SELECT * FROM students")->fetchAll();
$totalStudents = count($students);
$admitted = 0;
$notAdmitted = 0;
$sumGrades = 0;
$grades = [];

$statistics = [
    "GI"    => ["total" => 0, "admitted" => 0, "sum" => 0],
    "ISITW" => ["total" => 0, "admitted" => 0, "sum" => 0],
];

foreach ($students as $student) {
    $grade = (float)$student["grade"];
    $program = $student["program"];
    $sumGrades += $grade;
    $grades[] = $grade;

    if (getResult($grade) === "Admis") $admitted++;
    else $notAdmitted++;

    if (!isset($statistics[$program])) {
        $statistics[$program] = ["total" => 0, "admitted" => 0, "sum" => 0];
    }
    $statistics[$program]["total"]++;
    $statistics[$program]["sum"] += $grade;
    if ($grade >= 10) $statistics[$program]["admitted"]++;
}

$average = $totalStudents > 0 ? $sumGrades / $totalStudents : 0;
$successRate = $totalStudents > 0 ? ($admitted / $totalStudents) * 100 : 0;
$maxGrade = $totalStudents > 0 ? max($grades) : null;
$minGrade = $totalStudents > 0 ? min($grades) : null;

renderHeader("Tableau de bord", "dashboard.php");
echo "<h1>Tableau de bord pédagogique</h1>";

if ($totalStudents === 0): ?>
    <p>Aucun étudiant n'est enregistré : aucune statistique ne peut être calculée.</p>
<?php else: ?>
    <div class="kpi-grid">
        <div class="card kpi"><span>Effectif</span><strong><?= $totalStudents ?></strong></div>
        <div class="card kpi"><span>Admis</span><strong class="ok"><?= $admitted ?></strong></div>
        <div class="card kpi"><span>Non admis</span><strong class="ko"><?= $notAdmitted ?></strong></div>
        <div class="card kpi"><span>Moyenne générale</span><strong><?= number_format($average, 2, ",", " ") ?></strong></div>
        <div class="card kpi"><span>Maximum</span><strong><?= number_format((float)$maxGrade, 2, ",", " ") ?></strong></div>
        <div class="card kpi"><span>Minimum</span><strong><?= number_format((float)$minGrade, 2, ",", " ") ?></strong></div>
        <div class="card kpi"><span>Taux de réussite</span><strong><?= number_format($successRate, 2, ",", " ") ?> %</strong></div>
    </div>

    <h2>Statistiques par filière</h2>
    <table class="table">
        <thead>
            <tr><th>Filière</th><th>Effectif</th><th>Admis</th><th>Moyenne</th><th>Réussite</th></tr>
        </thead>
        <tbody>
        <?php foreach ($statistics as $program => $s):
            $avg = $s["total"] > 0 ? $s["sum"] / $s["total"] : 0;
            $rate = $s["total"] > 0 ? ($s["admitted"] / $s["total"]) * 100 : 0; ?>
            <tr>
                <td><?= e($program) ?></td>
                <td><?= (int)$s["total"] ?></td>
                <td><?= (int)$s["admitted"] ?></td>
                <td><?= number_format($avg, 2, ",", " ") ?></td>
                <td><?= number_format($rate, 2, ",", " ") ?> %</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif;
renderFooter();