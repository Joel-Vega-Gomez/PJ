<?php

function carregarProductes(){

    $json = file_get_contents("../data/productes.json");

    // Convertir JSON a array de PHP
    $productos = json_decode($json, true);

    foreach ($productos as $producto) {
        echo '<div id="targeta01" class="targetaProdcute">
        <img src="'.$producto["imagen"].'" alt="" id="imatgeProducte01">
        <p id="titol">'.$producto["nombre"].'</p>
        <p id="descripcio">'.$producto["descripcion"].'</p>
        <p id="preu">'.$producto["precio"].'</p>
        <button id="comprar">Comprar</button>
    </div>';
    }
};


?>