<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Producten</title>
</head>
<body>
    <h1>Producten</h1>
    <?php if ($aantalRijen > 0) { ?>
    <ul>
        <?php foreach ($producten as $product):?>
            <li>
                <strong>Naam:</strong><?= $product['naam'] ?><br>
                <img src="media/<?= $product['afbeelding'] ?>"<br>
                <p>Omschrijving:</p><?= $product['omschrijving'] ?><br>
                <p>Maat:</p><?= $product['maat'] ?><br>
                <p>Prijs:</p><?= number_format($product['prijs'], 2, ',', '.') ?><br>
            </li>
            <hr>
    </ul>
<?php endforeach; } else { ?>
    <p>Geen resultaten gevonden</p>
<?php } ?>

<h1>Producten toevoegen</h1>
    <form action="index.php" method="POST" enctype="multipart/form-data">
        <label for="naam">Naam:</label>
        <input type="text" id="naam" name="naam" required><br><br>

        <label for="omschrijving">Omschrijving:</label>
        <textarea id="omschrijving" name="omschrijving" required></textarea><br><br>

        <label for="maat">Maat:</label>
        <input type="text" id="maat" name="maat" required><br><br>

        <label for="afbeelding">Afbeelding:</label>
        <input type="text" id="afbeelding" name="afbeelding"><br><br>

        <label for="prijs">Prijs:</label>
        <input type="number" id="prijs" name="prijs" step="0.01" required><br><br>

        <input type="submit" value="Toevoegen">
    </form>
</body>
</html>