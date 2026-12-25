<?php
// 1. Učitavanje konekcije i pomoćnih funkcija
require_once 'includes/db.php';
require_once 'includes/functions.php';

// 2. Obrada kliknutog dugmeta (POST zahtev)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akcija = $_POST['akcija'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($akcija === 'dodaj') {
        $noviNaslov = trim($_POST['naslov'] ?? '');
        $noviPredmet = trim($_POST['predmet'] ?? '');

        if ($noviNaslov !== '' && $noviPredmet !== '') {
            $sql = "INSERT INTO zadaci (naslov, predmet) VALUES (:naslov, :predmet)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':naslov' => $noviNaslov,
                ':predmet' => $noviPredmet
            ]);
        }
    } elseif ($akcija === 'promeni_status') {
        $stmt = $pdo->prepare("UPDATE zadaci SET zavrseno = NOT zavrseno WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } elseif ($akcija === 'obrisi') {
        $stmt = $pdo->prepare("DELETE FROM zadaci WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    header("Location: task_manager.php");
    exit;
}

// 3. Čitanje svih zadataka iz baze za prikaz
$stmt = $pdo->query("SELECT * FROM zadaci ORDER BY id DESC");
$zadaci = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task manager</title>
</head>
<body>

    <form action="" method="POST">
        <input type="text" name="naslov" placeholder="Unesite naslov" required>
        <input type="text" name="predmet" placeholder="Unesite predmet" required>
        <input type="hidden" name="akcija" value="dodaj">
        <button type="submit">Dodaj zadatak</button>
    </form>

    <ol>
        <?php foreach ($zadaci as $zadatak): ?>
            <li>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="akcija" value="promeni_status">
                    <input type="hidden" name="id" value="<?= $zadatak['id'] ?>">
                    <button type="submit">Promeni status</button>
                </form>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="akcija" value="obrisi">
                    <input type="hidden" name="id" value="<?= $zadatak['id'] ?>">
                    <button type="submit">Obriši</button>
                </form>

                <?= e($zadatak['naslov']) ?> (<?= e($zadatak['predmet']) ?>) — 
                <strong><?= prikaziStatus($zadatak) ?></strong>
            </li>
        <?php endforeach; ?>
    </ol>

</body>
</html>
