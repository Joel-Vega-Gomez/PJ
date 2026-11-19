<?php

function carregarProductes(){

    $json = file_get_contents("../data/productes.json");

    // Convertir JSON a array de PHP
    $productos = json_decode($json, true);

    foreach ($productos as $producto) {
        echo '<div id="targeta01" class="targetaProdcute">
        <img src="'.$producto["imagen"].'" alt="'.$producto["nombre"].'" id="imatgeProducte01">
        <p id="titol">'.$producto["nombre"].'</p>
        <p id="descripcio">'.$producto["descripcion"].'</p>
        <p id="preu">'.$producto["precio"].'€</p>
        <button id="comprar">Comprar</button>
        </div>';
    }
};

function ofertaProductes() { 
    $json = file_get_contents("../data/productes.json");
    $productos = json_decode($json, true);

    $descompteOferta = 0.14;
    
    $clavesAleatorias = array_rand($productos, 2);
    
    foreach ($clavesAleatorias as $indice) {
        $producto = $productos[$indice];
        $preuOferta = number_format($producto["precio"] - ($producto["precio"] * $descompteOferta), 2);
        echo '<div class="targetaProducte">
        <img src="' . $producto["imagen"] . '" alt="' . $producto["nombre"] . '" class="imatgeProducte">
        <p class="titol">' . $producto["nombre"] . '</p>
        <p class="descripcio">' . $producto["descripcion"] . '</p>
        <p class="preu">' . $preuOferta . '€</p>
        <button id="comprar">Comprar</button> </div>';
    }

}

?>