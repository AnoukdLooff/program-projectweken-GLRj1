<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=shopping_cart" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Winkelwagen</title>
</head>
<body>
<section class="top-bar"><p>Snelle en betrouwbare levering</p></section>
<header>
    <section class="icon-n-menu">
        <a href="index.html"><img src="./images/Duurzaamheid-icon.png" width="70px" height="70px"></a>
        <div class="dropdown">
            <button class="dropdown-toggle"><p class="menu quicksand-title">Menu</p><span class="hamburger material-symbols-rounded">menu</span></button>
            <div class="dropdown-menu">
                <a href="detailpagina.html">Detailpagina</a>
                <a href="winkelmand.html">Winkelmand</a>
            </div>
        </div>
    </section>
    <a href="winkelmand.html" class="winkelmandknop"><span class="material-symbols-outlined">shopping_cart</span></a>
</header>
<main>
    <section class="winkelmand">
        <section class="bestelling">
            <h2>Bestelde Artikelen</h2>
            <table style="width:100%; border-collapse: collapse;">
                <thead>
                <tr>
                    <th style="text-align:left; border-bottom: 1px solid #ccc;">Artikel</th>
                    <th style="text-align:right; border-bottom: 1px solid #ccc;">Prijs</th>
                    <th style="text-align:right; border-bottom: 1px solid #ccc;">Aantal</th>
                    <th style="text-align:right; border-bottom: 1px solid #ccc;">Subtotaal</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $totaal = 0;
                foreach ($besteldeArtikelen as $artikel) {
                    $subtotaal = $artikel["Prijs"] * $artikel["Aantal"];
                    $totaal += $subtotaal;
                    ?>
                    <tr>
                        <td><?= $artikel["Naam"]; ?></td>
                        <td style="text-align:right;">€<?= number_format($artikel["Prijs"], 2, ',', '.'); ?></td>
                        <td style="text-align:right;"><?= $artikel["Aantal"]; ?></td>
                        <td style="text-align:right;">€<?= number_format($subtotaal, 2, ',', '.'); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right; font-weight: bold; border-top: 1px solid #ccc;">Totaal:</td>
                    <td style="text-align:right; font-weight: bold; border-top: 1px solid #ccc;">€<?= number_format($totaal, 2, ',', '.'); ?></td>
                </tr>
                </tfoot>
            </table>
        </section>
        <section class="bestelinfo">
            <section class="formulier-container">
                <h2>Bestelformulier</h2>
                <form action="#" method="post" class="bestel-formulier">
                    <label for="naam">Naam</label>
                    <input type="text" id="naam" name="naam" value="<?= htmlspecialchars($naam) ?>" required>
                    <?= isset($errors["naam"]) ? "<p class='error'>{$errors['naam']}</p>" : "" ?>

                    <label for="email">E-mailadres</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                    <?= isset($errors["email"]) ? "<p class='error'>{$errors['email']}</p>" : "" ?>

                    <label for="adres">Adres</label>
                    <input type="text" id="adres" name="adres" value="<?= htmlspecialchars($adres) ?>" required pattern="[a-zA-Z0-9\s\-]+" title="Gebruik alleen letters, cijfers, spaties en streepjes.">
                    <?= isset($errors["adres"]) ? "<p class='error'>{$errors['adres']}</p>" : "" ?>

                    <button type="submit">Bestel</button>
                </form>
            </section>
        </section>
    </section>
</main>
<style>
    body {
        padding: 0;
        margin: 0;
        background-color: #F2F8F4;
    }

    .material-symbols-outlined {
        font-size: 46px;
        font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 48
    }

    .material-symbols-rounded {
        font-size: 40px;
        font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 40
    }

    .quicksand-title {
        font-family: "Quicksand", sans-serif;
        font-optical-sizing: auto;
        font-weight: 500;
        font-style: normal;
    }

    .quicksand-text {
        font-family: "Quicksand", sans-serif;
        font-optical-sizing: auto;
        font-weight: 400;
        font-style: normal;
    }


    .winkelmandknop{
        /* margin-top: 10px; */
        margin-right: 20px;
        color: black;
    }

    .top-bar{
        color: white;
        background-color: black;
        display: flex;
        justify-content: center;
    }

    .top-bar p{
        margin: 2px;
    }

    header{
        background-color: #94C7A6;
        padding: 10px 10px 0px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .icon-n-menu{
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .menu{
        display: block;
    }

    .hamburger{
        display: none;
    }

    @media screen and (max-width: 660px) {
        .menu{
            display: none;
        }

        .hamburger{
            display: block;
        }
    }

    .winkelmand{
        display: flex;
        background-color: #94C7A6;
        width: 80%;
        height: 650px;
        justify-self: center;
        margin-top: 30px;
        padding: 20px;
    }

    .bestelling{
        background-color: white;
        width: 40%;
        margin-right: 20px;
    }

    .bestelinfo{
        background-color: white;
        width: 60%;
    }

    .formulier-container {
        background-color: #f2f8f4;
        width: 80%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .formulier-container h2 {
        color: #333;
        margin-bottom: 20px;
    }

    .bestel-formulier {
        background-color: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        max-width: 500px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .bestel-formulier label {
        font-weight: bold;
        color: #333;
    }

    .bestel-formulier input,
    .bestel-formulier textarea {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        background-color: #f2f8f4;
        color: #333;
    }

    .bestel-formulier input:focus,
    .bestel-formulier textarea:focus {
        outline: none;
        border-color: #94c7a6;
        box-shadow: 0 0 5px rgba(148, 199, 166, 0.7);
    }

    .bestel-formulier button {
        background-color: #94c7a6;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .bestel-formulier button:hover {
        background-color: #7bb892;
    }

    .dropdown {
        position: relative;
        margin-left: 30px;
    }

    .dropdown-toggle {
        background: none;
        border: none;
        font-size: 30px;
        cursor: pointer;
        color: black;
    }

    .dropdown-toggle:hover{
        color: white;
        background-image: radial-gradient(circle, rgba(0,0,0,0.7) 15%, rgba(0,0,0,0.5) 52%, rgba(0,0,0,0) 100%);
    }

    .dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        background-color: white;
        border: 1px solid #ccc;
        border-radius: 4px;
        min-width: 150px;
        box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        display: none;
        flex-direction: column;
        z-index: 10;
    }

    .dropdown-menu a {
        padding: 10px;
        color: black;
        text-decoration: none;
        display: block;
    }

    .dropdown-menu a:hover {
        background-color: #f0f0f0;
    }

    .dropdown:hover .dropdown-menu {
        display: flex;
    }

    .error {
        color: red;
        font-size: 0.9em;
    }
</style>
</body>
</html>