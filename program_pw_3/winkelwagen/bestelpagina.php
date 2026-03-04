<?php

session_start();


if (isset($_SESSION["bestelling_succes"])) {
    $success = $_SESSION["bestelling_succes"];
    $naam = $_SESSION["naam"];
    $email = $_SESSION["email"];
    $adres = $_SESSION["adres"];
    $besteldeArtikelen = $_SESSION["artikelen"];

    unset($_SESSION["bestelling_succes"]);
    unset($_SESSION["naam"], $_SESSION["email"], $_SESSION["adres"], $_SESSION["artikelen"]);
}

$besteldeArtikelen = [
    [
        "Naam" => "Bank Leon",
        "Prijs" => 2081.67,
        "Aantal" => 1
    ],
    [
        "Naam" => "Bed Johan",
        "Prijs" => 1016.50,
        "Aantal" => 1
    ],
    [
        "Naam" => "Fauteuil Esther",
        "Prijs" => 1054.61,
        "Aantal" => 1
    ],
    [
        "Naam" => "Stoelen Folmer",
        "Prijs" => 921.21,
        "Aantal" => 6
    ],
    [
        "Naam" => "Eettafel Ellen",
        "Prijs" => 1618.05,
        "Aantal" => 1
    ]
];

$errors = [];
$naam = $email = $adres = "";
$formIsValid = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["naam"])) {
        $errors["naam"] = "Naam is verplicht.";
    } else {
        $naam = htmlspecialchars(trim($_POST["naam"]));
        if (!preg_match("/^[a-zA-Z-' ]*$/", $naam)) {
            $errors["naam"] = "Alleen letters en spaties zijn toegestaan.";
        }
    }


    if (empty($_POST["email"])) {
        $errors["email"] = "E-mailadres is verplicht.";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Ongeldig e-mailadres.";
        }
    }


    if (empty($_POST["adres"])) {
        $errors["adres"] = "Adres is verplicht.";
    } elseif (!preg_match("/^[a-zA-Z0-9\s\-]+$/", $_POST["adres"])) {
        $errors["adres"] = "Adres mag alleen letters, cijfers, spaties en streepjes bevatten.";
    } else {
        $adres = htmlspecialchars(trim($_POST["adres"]));
    }


    if (empty($errors)) {
        $formIsValid = true;
    }
}

if ($formIsValid) {
    $datum = date("Y-m-d H:i:s");
    $bestellingTekst = "Bestelling geplaatst op $datum\n";
    $bestellingTekst .= "Naam: $naam\n";
    $bestellingTekst .= "E-mail: $email\n";
    $bestellingTekst .= "Adres: $adres\n\n";
    $bestellingTekst .= "Artikelen:\n";

    $totaal = 0;
    foreach ($besteldeArtikelen as $artikel) {
        $subtotaal = $artikel["Prijs"] * $artikel["Aantal"];
        $totaal += $subtotaal;
        $bestellingTekst .= "- {$artikel['Naam']} ({$artikel['Aantal']}x) - €" . number_format($subtotaal, 2, ',', '.') . "\n";
    }

    $bestellingTekst .= "\nTotaal: €" . number_format($totaal, 2, ',', '.') . "\n";
    $bestellingTekst .= str_repeat("-", 40) . "\n";

    file_put_contents("bestellingen.txt", $bestellingTekst, FILE_APPEND);

    session_start();
    $_SESSION["bestelling_succes"] = true;
    $_SESSION["naam"] = $naam;
    $_SESSION["email"] = $email;
    $_SESSION["adres"] = $adres;
    $_SESSION["artikelen"] = $besteldeArtikelen;

    header("Location: bevestiging.php");
    exit();
}


include_once("views/bestelpagina_view.php");