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
        <p id="preu">'.$producto["precio"].'</p>
        <button id="comprar">Comprar</button>
        </div>';
    }
};

function ofertaProductes() { 
    $json = file_get_contents("../data/productes.json");
    $productos = json_decode($json, true);

    //Comprobamos que haya al menos 2 productos en el JSON 
    if (is_array($productos) && count($productos) >= 2) { 
    // Obtenemos 2 claves aleatorias distintas sin repetir 
        $clavesAleatorias = array_rand($productos, 2);
        //Recorremos solo las claves elegidas 
        foreach ($clavesAleatorias as $indice) {
            $producto = $productos[$indice];
            echo '<div class="targetaProducte">
            <img src="' . $producto["imagen"] . '" alt="' . $producto["nombre"] . '" class="imatgeProducte">
            <p class="titol">' . $producto["nombre"] . '</p>
            <p class="descripcio">' . $producto["descripcion"] . '</p>
            <p class="preu">' . $producto["precio"] . '</p>
            <button id="comprar">Comprar</button> </div>';
        }
    }
}

?>