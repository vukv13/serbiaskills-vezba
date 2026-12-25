<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vežba forma - Task Manager</title>
</head>
<body>

    <form action="" method="POST">
        <input type="text" name="naslov" placeholder="Unesite naslov" required>
        <input type="text" name="predmet" placeholder="Unesite predmet" required>
        <button type="submit">Dodaj zadatak</button>
    </form>

    <?php
    // Pomoćne funkcije
    function e($tekst) {
        return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
    }

    function prikaziStatus($zadatak) {
        return $zadatak['zavrseno'] ? "Završeno ✅" : "U toku ⏳";
    }

    // Početna lista zadataka
    $zadaci = [
        [
            'naslov' => 'Prođi lekcije',
            'predmet' => 'PHP',
            'zavrseno' => false
        ],
        [
            'naslov' => 'Setup',
            'predmet' => 'Takmičenje',
            'zavrseno' => true
        ]
    ];

    // Provera da li je forma poslata
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $noviNaslov = trim($_POST['naslov'] ?? '');
        $noviPredmet = trim($_POST['predmet'] ?? '');

        // Proveravamo da su OBA polja popunjena
        if ($noviNaslov !== '' && $noviPredmet !== '') {
            $noviNiz = [
                'naslov' => $noviNaslov,
                'predmet' => $noviPredmet,
                'zavrseno' => false
            ];

            // KLJUČNI KORAK: Ubacujemo novi zadatak na kraj glavnog niza $zadaci
            $zadaci[] = $noviNiz;
        }
    }
    ?>

    <h2>Lista zadataka:</h2>
    <ol>
        <?php foreach ($zadaci as $zadatak): ?>
            <li>
                <?= e($zadatak['naslov']) ?> (<?= e($zadatak['predmet']) ?>) — 
                <strong><?= prikaziStatus($zadatak) ?></strong>
            </li>
        <?php endforeach; ?>
    </ol>

</body>
</html>
