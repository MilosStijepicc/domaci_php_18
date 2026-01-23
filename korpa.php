<?php

    

    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    if(!isset($_POST['id_proizvoda']) or empty($_POST['id_proizvoda'])){
        die ("Morate unijeti ID proizvoda!");
    }
    if(!isset($_POST['kolicina']) or empty($_POST['kolicina'])){
        die ("Morate unijeti ID proizvoda!");
    }

    require_once "Logika/baza.php";

    $idProizvoda = $_POST['id_proizvoda'];
    $kolicina = $_POST['kolicina'];

    $idKorisnika = $_SESSION['user_id'];
    
    $rezultat = $baza->query("SELECT cijena FROM proizvodi WHERE id = $idProizvoda");

    $redIzBaze = $rezultat->fetch_assoc();
    $cijena = $redIzBaze['cijena'];

    $cijena = $cijena * $kolicina;

    $idProizvoda = $baza-> real_escape_string($idProizvoda);
    $kolicina = $baza-> real_escape_string($kolicina);
    $cijena = $baza-> real_escape_string($cijena);
    $idKorisnika = $baza-> real_escape_string($idKorisnika);
    
    $baza->query("INSERT INTO narudzbine (id_proizvoda, id_korisnika, cijena, kolicina) VALUES('$idProizvoda', '$idKorisnika', '$cijena', '$kolicina') ");
    $ime = $baza->query("SELECT narudzbine.kolicina, narudzbine.cijena, proizvodi.ime
    FROM narudzbine WHERE narudzbine.id_korisnika = $idKorisnika");
    
?>
