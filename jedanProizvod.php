<?php

    if(!isset($_GET['id']) or empty($_GET['id'])){
        die ("Fali ID proizvoda!");
    }

    require_once "Logika/baza.php";

    $idProizvoda = $_GET['id'];

    $rezultat = $baza->query("SELECT * FROM proizvodi WHERE id = $idProizvoda ");
    
    if($rezultat->num_rows == 0){
        die ("Taj ID ne postoji!");
    }

    $proizvod = $rezultat->fetch_assoc();

    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }

?>

<html>

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="CSS/jedanProizvod.css">
        <title> <?= $proizvod['ime'] ?></title>
    </head>

    <body>
        
        <div class="product">

            <h1> <?= $proizvod['ime'] ?> </h1>
            <p> <?= $proizvod['opis'] ?> </p>
            <p> Cijena proizvoda: <?= $proizvod['cijena'] ?> </p>
            
            <?php if($proizvod['kolicina']  < 1): ?>

                <p> Nema na stanju. </p>
                
            <?php else: ?>

                <p> Na stanju: <?= $proizvod['kolicina'] ?> </p>

            <?php endif; ?>

            <?php if(isset($_SESSION['ulogovan'])): ?>

                <form method="POST" action="korpa.php">
                    <input type="number" name="kolicina" placeholder="Unesite kolicinu proizvoda">
                    <input type="hidden" name="id_proizvoda" value="<?= $proizvod['id'] ?>">
                    <button> Dodaj u korpu </button>
                </form>

            <?php else: ?>

                <a href="loginovanje.php"> Kliknite da se ulogujete kako bi dodali u korpu </a>

            <?php endif; ?>

        </div>

    </body>

</html>