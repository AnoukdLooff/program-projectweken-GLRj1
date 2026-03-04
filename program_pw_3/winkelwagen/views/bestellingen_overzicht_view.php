<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Bestellingen Overzicht</title>
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #f2f8f4;
            padding: 20px;
        }
        h1 {
            color: #2b5932;
        }
        pre {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 16px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
<h1>Bestellingen Overzicht</h1>
<p>Hieronder zie je een overzicht van alle bestellingen:</p>

<pre><?= htmlspecialchars($content) ?>
    </pre>

<a href="bevestiging.php">
    <button style="background-color: #94c7a6;
        color: white;
        padding: 12px 20px;
        margin-top: 10px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;"
    >Terug naar bevestiging pagina
    </button>
</a>
</body>
</html>
