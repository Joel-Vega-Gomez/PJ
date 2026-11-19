<?php
require_once __DIR__ . '/../config/config.php';

$rutaImagen = 'http://localhost:5173/src/assets/logoPJZ.png';

echo '<header>

        <img src="'.$rutaImagen.'" alt="" id="logo">
        <p id="titol"></p>
        <nav>
            <ul>
                <li><a href="' . PAGINA_INICI . '">Inici</a></li>
                <li><a href="' . PAGINA_COMPRA . '">Comprar</a></li>
                <li><a href="' . PAGINA_FINAL . '">Finalització</a></li>
                <li><a href="' . PAGINA_ADMIN . '">Administració</a></li>
                <li><a href="' . PAGINA_CONDICIONS . '">Política</a></li>
            </ul>
            <button id="cambiarDeTema"></button>
            <button id="carreto"></button>
        </nav>

    </header>';
?>