
<?php
require_once __DIR__ . '/../config/config.php';

$rutaImagen = 'fotos/logoPJZ.png';

echo '<header>

        <img src="'.$rutaImagen.'" alt="" id="logo" width="70px">
        <p id="titol"></p>

        <nav>
            <h1 style="display: inline;">Cantina PJ</h1>

            <label id="hamburger" class="menuOcult">
                <input type="checkbox" id="hamburger2">
                <svg viewBox="0 0 32 32">
                    <path class="line line-top-bottom" d="M27 10 13 10C10.8 10 9 8.2 9 6 9 3.5 10.8 2 13 2 15.2 2 17 3.8 17 6L17 26C17 28.2 18.8 30 21 30 23.2 30 25 28.2 25 26 25 23.8 23.2 22 21 22L7 22"></path>
                    <path class="line" d="M7 16 27 16"></path>
                </svg>
            </label>
        </nav>

        <div id="navOcult" class="ocult">
            <ul>
                <li><a href="' . PAGINA_INICI . '">Inici</a></li>
                <li><a href="' . PAGINA_COMPRA . '">Comprar</a></li>
                <li><a href="' . PAGINA_ADMIN . '">Administració</a></li>
                <li><a href="' . PAGINA_CONDICIONS . '">Política</a></li>
            </ul>

            <button id="cambiarDeTema"></button>
            <a href="compra.php"><button id="carretoHeader">C</button></a>

            <form action="adminComandes.php" method="POST" style="display: inline;">
                <button type="submit" name="tancarSessio" style=" border: 0; padding: 10px 14px; background-color: rgba(255, 0 ,0 ,0.1); margin: 10px; border-radius: 20px; color: #c44;">Tancar sessió</button>
            </form>
        </div>

    </header>';
?>
