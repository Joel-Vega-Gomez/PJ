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
    <div id="carreto">

        <p id="titol"></p>
        <p id="buidar"></p>
        <table>
            <tr>
                <th style="border: 1px solid black;" rowspan="2">---</th>
                <th style="border: 1px solid black;">---</th>
                <th style="border: 1px solid black;">---</th>
                <th style="border: 1px solid black;">---</th>
            </tr>
            <tr>
                <td style="border: 1px solid black;" colspan="2">---</td>
                <td style="border: 1px solid black;">--</td>
            </tr>
        </table>
        <p id="total"></p>
        <p id="preu"></p>
        <button id="finalitzarCompra"></button>

    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>