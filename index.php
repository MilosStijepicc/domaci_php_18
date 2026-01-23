<?php

    require_once "Logika/baza.php";

    $rezultat = $baza->query("SELECT * FROM proizvodi");

    $proizvodi = $rezultat->fetch_all(MYSQLI_ASSOC);

    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }

?>

<!DOCTYPE html>

<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Proizvodi</title>
        <link rel="stylesheet" href="CSS/style.css">
    </head>

    <body>

        <nav>
            <a href="index.php">Glavna</a>
            <?php if (isset($_SESSION['ulogovan'])): ?>
            <a href="Logika/prekini_sesiju.php">Logout</a>
            <a href="moja_korpa.php"> Korpa </a>
            <?php else: ?>
                <a href="loginovanje.php">Login</a>
            <?php endif; ?> 
        </nav>


        <h1 class="search-bar"> Pretrazite proizvode </h1>

        <form class="search-bar" action="Logika/pretraga.php">
            <input type="text" name="trazilica" placeholder="Pretraga" method="GET">
            <button> Pretrazi </button> 
        </form>
        
        <div class="products">

            <?php foreach($proizvodi as $proizvod): ?>

                <div class="product">
                    <h1> <?= $proizvod['ime'] ?> </h1>
                    <p> <?= $proizvod['opis'] ?> </p>
                    <p> Cijena proizvoda: <?= $proizvod['cijena'] ?> </p>
                
            <?php if($proizvod['kolicina']  < 1): ?>

                    <p> Nema na stanju. </p>
                    
            <?php else: ?>

                    <p> Na stanju: <?= $proizvod['kolicina'] ?> </p>

            <?php endif; ?>
                    <a class="closer-look" href="jedanProizvod.php?id=<?= $proizvod['id'] ?>"> Pogledaj proizvod </a>
                </div>
            <?php endforeach; ?>
        </div>


    </body>

</html>