<?php
$file = 'bestellingen.txt';

if (file_exists($file)) {
    $content = file_get_contents($file);
} else {
    $content = "Geen bestellingen gevonden.";
}

include_once("views/bestellingen_overzicht_view.php");