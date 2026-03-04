<?php
require 'config.php';

$query = "SELECT * FROM product";
$stmt = $pdo->prepare($query);
$stmt->execute();

$producten = $stmt->fetchAll();

$aantalRijen  = count($producten);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $db = new PDO('sqlite:items.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $naam = trim($_POST['naam']);
    $omschrijving = trim($_POST['omschrijving']);
    $maat = trim($_POST['maat']);
    $afbeelding = trim($_POST['afbeelding']);
    $prijs = $_POST['prijs'];

    if (empty($naam)) {
        echo "Naam is verplicht.<br>";
        exit;
    }

    if (empty($omschrijving)) {
        echo "Omschrijving is verplicht.<br>";
        exit;
    }

    if (empty($maat)) {
        echo "Maat is verplicht.<br>";
        exit;
    }

    if (!is_numeric($prijs) || $prijs <= 0) {
        echo "Prijs moet een positief getal zijn.<br>";
        exit;
    }
    $sql = "INSERT INTO product (naam, omschrijving, maat, afbeelding, prijs) 
            VALUES (:naam, :omschrijving, :maat, :afbeelding, :prijs)";


    $stmt = $db->prepare($sql);
    $stmt->bindParam(':naam', $naam);
    $stmt->bindParam(':omschrijving', $omschrijving);
    $stmt->bindParam(':maat', $maat);
    $stmt->bindParam(':afbeelding', $afbeeldingUrl);
    $stmt->bindParam(':prijs', $prijs);


    if ($stmt->execute()) {
        echo "Product succesvol toegevoegd!<br>";
    } else {
        echo "Er is een fout opgetreden bij het toevoegen van het product.<br>";
    }
}

include 'views/index_view.php';