<?php
require_once __DIR__ . '/../config/config.php';

echo '<footer>
        <div id="info">
            <div id="cantina">
                <strong>Cantina del institut</strong>
                <p>Sabor, energia y bon rotllo entre classe</p>
                <p>Grup DAW - IES Thos i Codina</p>
            </div>
            <div id="contacte">
                <strong>Contacte</strong>
                <p><span class="icon-phone"></span>Av. de la Educación 123, 08000 Barcelona</p>
                <p><span class="icon-location"></span>+34 937 300 700</p>
                <p><span class="icon-drawer2"></span>cantina@iesthosicodina.cat</p>
            </div>
            <div id="links">
                <strong>Links</strong>
                <li><a href="' . PAGINA_INICI . '">Inici</a></li>
                <li><a href="' . PAGINA_COMPRA . '">Comprar</a></li>
                <li><a href="' . PAGINA_FINAL . '">Finalització</a></li>
                <li><a href="' . PAGINA_ADMIN . '">Administració</a></li>
                <li><a href="' . PAGINA_CONDICIONS . '">Política</a></li>
            </div>
        </div>
        <div id="copyright">
            <p></p>
        </div>
    </footer>';
?>