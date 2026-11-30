<?php require_once __DIR__ . '/../includes/funcions.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina Compra</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <section id="catalegProductes">
        <h2 id="titol"></h2>
        <p id="descripcio"></p>
        <!-- Aquesta part es la cerca per categories i no sabes si es fara -->
            <!-- <input type="text" id="cercar"> -->
            <!-- <button id="categoria01"></button><button id="categoria02"></button><button id="categoria03"></button><button id="categoria04"></button><button id="categoria05"></button><button id="categoria06"></button><button id="categoria07"></button> -->
        <!-- Aquesta abreviatura emet genera les 6 targetes -->
        <!-- div#targeta$$.targetaProdcute*3>img#imatgeProducte$$+p#categoria+p#titol+p#descripcio+p#preu+button#comprar -->
        <?php carregarProductes() ?>
    </section>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>