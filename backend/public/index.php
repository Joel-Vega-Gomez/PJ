<?php
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina inici</title>

    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
    
</head>
<body>
    <?php
    include_once __DIR__ . '/../includes/header.php';
    ?>
    <section id="infoInici"> <!--La imatge de fons se li posa a aquesta section -->

        <p id="fraccioDelDia"></p>
        <h1 id="titol"></h1>
        <p id="descripcio"></p>
        <button id="comprar"></button>
        <button id="veureOfertes"></button>

    </section>
    <section id="seccioTargetes">

        <h2 id="titol"></h2>
        <p id="descripcio"></p>

        <!-- div#targeta$$.targetaProdcute*3>img#imatgeProducte$$+p#titol+p#descripcio+p#preu+button#comprar -->
        <div id="targeta01" class="targetaProdcute">
            <img src="" alt="" id="imatgeProducte01">
            <p id="titol"></p>
            <p id="descripcio"></p>
            <p id="preu"></p>
            <button id="comprar"></button>
        </div>
        <div id="targeta02" class="targetaProdcute">
            <img src="" alt="" id="imatgeProducte02">
            <p id="titol"></p>
            <p id="descripcio"></p>
            <p id="preu"></p>
            <button id="comprar"></button>
        </div>
        <div id="targeta03" class="targetaProdcute">
            <img src="" alt="" id="imatgeProducte03">
            <p id="titol"></p>
            <p id="descripcio"></p>
            <p id="preu"></p>
            <button id="comprar"></button>
        </div>

    </section>
    <footer>
        <div id="info">
            <div id="cantina"></div>
            <div id="contacte"></div>
            <div id="links"></div>
        </div>
        <div id="copyright">
            <p></p>
        </div>
    </footer>
</body>
</html>