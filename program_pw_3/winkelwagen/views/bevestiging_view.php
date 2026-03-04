<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Bevestiging</title>
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #f2f8f4;
            padding: 20px;
        }
        h1 {
            color: #2b5932;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            border-bottom: 1px solid #ccc;
        }
        th {
            text-align: left;
        }
    </style>
</head>
<body>
<h1>Bedankt voor je bestelling, <?= htmlspecialchars($naam) ?>!</h1>
<p>Hieronder zie je een overzicht van de bestelde artikelen:</p>

<h2>Bestelde Artikelen</h2>
<table>
    <tr>
        <th>Artikel</th>
        <th style="text-align:right;">Prijs</th>
        <th style="text-align:right;">Aantal</th>
        <th style="text-align:right;">Subtotaal</th>
    </tr>
    <?php
    $totaal = 0;
    foreach ($artikelen as $artikel):
        $subtotaal = $artikel["Prijs"] * $artikel["Aantal"];
        $totaal += $subtotaal;
        ?>
        <tr>
            <td><?= $artikel["Naam"] ?></td>
            <td style="text-align:right;">€<?= number_format($artikel["Prijs"], 2, ',', '.') ?></td>
            <td style="text-align:right;"><?= $artikel["Aantal"] ?></td>
            <td style="text-align:right;">€<?= number_format($subtotaal, 2, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="3" style="text-align:right;"><strong>Totaal:</strong></td>
        <td style="text-align:right;"><strong>€<?= number_format($totaal, 2, ',', '.') ?></strong></td>
    </tr>
</table>

<h2>Klantgegevens</h2>
<table>
    <tr><th>Naam</th><td><?= htmlspecialchars($naam) ?></td></tr>
    <tr><th>E-mailadres</th><td><?= htmlspecialchars($email) ?></td></tr>
    <tr><th>Adres</th><td><?= nl2br(htmlspecialchars($adres)) ?></td></tr>
</table>

<p style="margin-top: 30px;">Een kopie van je bestelling is opgeslagen. Je ontvangt binnenkort een bevestiging per e-mail.</p>

<form action="reset.php" method="post" style="margin-top: 30px;">
    <button type="submit" style="
        background-color: #94c7a6;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;"
    >Terug naar bestelpagina</button>
</form>

<a href="bestellingen_overzicht.php">
    <button style="background-color: #94c7a6;
        color: white;
        padding: 12px 20px;
        margin-top: 10px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;"
    >Overzicht van bestellingen
    </button>
</a>

</body>
</html>