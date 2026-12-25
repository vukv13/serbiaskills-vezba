<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //LEKCIJA 1
    $predmet = "Web Programiranje";
    $rokDana =3;
    $zavrseno=false;

    echo "Zadatak iz predmeta " . $predmet . " ima rok od " . $rokDana . " dana. ";


    //LEKCIJA 2 - NIZOVI

    //obicni (indeksirani) niz
    $predmeti = ["Web programiranje", "Baze podataka", "Programiranje u C#"];
    echo $predmeti[0];

    //asocijativni niz
    $zadatak1 = [
        "naslov" => "Vezbanje PHP nizova",
        "predmet" => "Web programiranje",
        "rokDana" => 3,
        "zavrseno" => false
    ];

    echo $zadatak1["naslov"];


    //LEKCIJA 3 - VISEDIMENZIONALNI NIZOVI

    echo "<h1>Lekcija 3: </h1>";

    $zadaci = [
        ['naslov'=>'Vezbanje PHP nizova',
        'predmet'=> 'Veb programiranje',
        'zavrseno'=> true
        ],
        [
            'naslov' => 'Kreiranje tabela u MariaDB',
            'predmet' => 'Baze podataka',
            'zavrseno'=> false
        ],
        [
            'naslov' => 'Povezivanje Git-a i GitHub-a',
            'predmet' => 'Web programiranje',
            'zavrseno'=> false
        ]
    ];

    

    ?>


    <!-- Petlja za zadatak 3 -->
     
    <ol>
        <?php
        // foreach($zadaci as $zadatak){
        // echo "<li>" . $zadatak['naslov'] . " (" . $zadatak['predmet'] . ")" . "</li>";
        // if($zadatak['zavrseno']){
        //     echo "Zadatak: " . $zadatak['naslov'] . "je zavrsen!✅";
        // }
        // else{
        //     echo "Zadatak: " . $zadatak['naslov'] . " je u toku ⏳ - preostalo " . $zadatak1['rokDana'] . " dana.";
        // }
        // }
        ?>
    </ol>


    <!-- Zad2 -->

    <?php

    echo "<h1>Zadatak 2:</h1>";

    $zadatak = [
        'predmet' => 'Baze podataka',
        'naslov' => 'SQL',
        'rok dana' => 15,
        'zavrseno' => false
    ];

    $zadatak['predmet'] = "Web programiranje";

    if($zadatak['zavrseno']){
        echo "<p>Status: Zadatak je zavrsen!</p>";
    }
    else{
        echo "<h1>Status: zadatak je u toku" . " (preostalo dana: " . $zadatak['rok dana'] . ")</h1>";
    }
    ?>


    <?php
    //LEKCIJA 4 - FUNKCIJE

    function prikaziStatus($zadatak){
        if($zadatak['zavrseno']){
            return "Zavrseno✅";
        }
        else{
            return "U toku⏳";
        }
    }

    //Pomocna funkcija
    function e($tekst) {
        return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
    }

    echo "<h1>Nova petlja:</h1>";
    foreach($zadaci as $zadatak){
    echo "<li>" . $zadatak['naslov'] . " (" . $zadatak['predmet'] . ")" . " Status: " . prikaziStatus($zadatak) . "</li>";
    }
    ?>

    <!-- LEKCIJA 6 -->

</body>
</html>