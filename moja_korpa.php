<?php

    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    if(!isset($_SESSION['ulogovan'])){
        die("Morate biti ulogovani da bi vidjeli ovu stranicu!");
    }

    require_once "Logika/baza.php";

    $userID = $_SESSION['user_id'];
    $rezultat = $baza->query(
    "SELECT narudzbine.kolicina, narudzbine.cijena, proizvodi.ime
    FROM narudzbine 
    INNER JOIN proizvodi ON proizvodi.id = narudzbine.id_proizvoda 
    WHERE narudzbine.id_korisnika = $userID");

    $narudzbine = $rezultat->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>

<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Korpa</title>
    </head>

    <body>
        
        <?php if($rezultat->num_rows == 0): ?>
            <h1>Nemate nijedan proizvod u korpi.</h1>
        <?php else: ?>

            <?php foreach($narudzbine as $narudzba): ?>
                
                <div>
                    <p>Proizvod: <?= $narudzba['ime'] ?></p>
                    <p>Kolicina: <?= $narudzba['kolicina'] ?></p>
                    <p>Cijena: <?= $narudzba['cijena'] ?> </p>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </body>

</html>