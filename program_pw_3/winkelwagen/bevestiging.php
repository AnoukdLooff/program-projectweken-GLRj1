<?php
session_start();

if (!isset($_SESSION["naam"])) {
    header("Location: bestelpagina.php");
    exit();
}

$naam = $_SESSION["naam"];
$email = $_SESSION["email"];
$adres = $_SESSION["adres"];
$artikelen = $_SESSION["artikelen"];

include_once("views/bevestiging_view.php");