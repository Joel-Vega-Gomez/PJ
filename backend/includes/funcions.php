<?php
require_once __DIR__ . '/../config/config.php';
function validarLogin() {
    if (isset($_POST["enviar"])) {

        if (empty($_POST["usuari"]) || empty($_POST["pass"])) {
            echo "Missing username/password";
        }

        if ($_POST["usuari"] == USUARI && $_POST["pass"] == CONTRASENYA) {
            $_SESSION["usuari"] = $_POST["usuari"];
            header("Location: adminComandes.php");
        } else {
            echo "Usuario o contraseña incorrectos";
        }
    }
}

function mostrarProductes() {
    $ruta = __DIR__ . "/../data/productes.json";

    $json = file_get_contents($ruta);

    $productes = json_decode($json, true);

    if (empty($productes)) {
        echo "<tr><td colspan='4'>No hi ha productes.</td></tr>";
        return;
    }

    foreach ($productes as $producte) {
        echo "
            <tr>
                <td id='producto'>" . htmlspecialchars($producte["nombre"]) . "</td>
                <td>" . htmlspecialchars($producte["precio"]) . " €</td>
                <td>
                    <form method='post'>
                        <button type='submit' class='editar' name='editar' value='" . htmlspecialchars($producte["id"]) . "'>Editar</button>
                    </form>
                </td>
                <td>
                    <form method='post'>
                        <button type='submit' class='eliminar' name='idProducte' value='" . htmlspecialchars($producte["id"]) . "'>Eliminar</button>
                    </form>
                </td>
            </tr>
        ";
    }
}


function mostrarTickets() {
    $ruta = __DIR__ . "/../data/comandes.json";
    $json = file_get_contents($ruta);
    $tickets = json_decode($json, true);
    if (empty($tickets)) {
        echo "No hi ha tickets.";
        return;
    }
    foreach ($tickets as $ticket) {
        echo "<div>";
            echo "<h3>Comanda #" . $ticket["id"] + 1 . "</h3>";
            echo "<p>Nom: " . $ticket["dadesClient"]["nom"] . "</p>";
            echo "<p>Telèfon: " . $ticket["dadesClient"]["telefon"] . "</p>";
            echo "<p>Email: " . $ticket["dadesClient"]["email"] . "</p>";
            echo "<strong>Productes:</strong>";
            foreach ($ticket["ticket"] as $producte) {
                echo "<li>";
                    echo "<ul>";
                    echo $producte["producte"] . " - ";
                    echo $producte["preu"] . " € x ";
                    echo $producte["quantitat"] . " = ";
                    echo $producte["subtotal"] . " €";
                    echo "</ul>";
                echo "</li>";

            }
            echo "<h4>Total: " . $ticket["total"] . " €</h4>";
            echo "<hr>";
        echo "</div>";
    }
}




function tancarSessio() {

    if (isset($_POST["tancarSessio"])) {

        session_unset();
        session_destroy();

        header("Location: admin.php");
    }
}


function carregarProductes(){

    $json = file_get_contents("../data/productes.json");

    // Convertir JSON a array de PHP
    $productos = json_decode($json, true);

    date_default_timezone_set('Europe/Madrid');

    $horaActual = date('H:i');

    $estaForaDeHorari = FALSE;

    for ($i = 0; $i < count($productos); $i++) {

        if (($productos[$i]["franja-horaria"] == "esmorzar") and $horaActual >= ESMORZAR_INICI && $horaActual < ESMORZAR_FINAL) {
            echo '<div id="targeta01" class="targetaProdcute">
                <img src="'.$productos[$i]["imagen"].'" alt="'.$productos[$i]["nombre"].'" id="imatgeProducte01">
                <strong id="titol">'.$productos[$i]["nombre"].'</strong>
                <p id="descripcio">'.$productos[$i]["descripcion"].'</p>
                <p id="preu">'.$productos[$i]["precio"].'<p id="simbol">€</p></p>
                <button id="comprar">Comprar</button>
            </div>';
            $estaForaDeHorari = TRUE;
        }
        
        elseif (($productos[$i]["franja-horaria"] == "dinar") and $horaActual >= DINAR_INICI && $horaActual < DINAR_FINAL) {
            echo '<div id="targeta01" class="targetaProdcute">
                <img src="'.$productos[$i]["imagen"].'" alt="'.$productos[$i]["nombre"].'" id="imatgeProducte01">
                <strong id="titol">'.$productos[$i]["nombre"].'</strong>
                <p id="descripcio">'.$productos[$i]["descripcion"].'</p>
                <p id="preu">'.$productos[$i]["precio"].'<p id="simbol">€</p></p>
                <button id="comprar">Comprar</button>
            </div>';
            $estaForaDeHorari = TRUE;
        }
        
        elseif (($productos[$i]["franja-horaria"] == "berenar") and $horaActual >= BERENAR_INICI && $horaActual < BERENAR_FINAL) {
            echo '<div id="targeta01" class="targetaProdcute">
                <img src="'.$productos[$i]["imagen"].'" alt="'.$productos[$i]["nombre"].'" id="imatgeProducte01">
                <strong id="titol">'.$productos[$i]["nombre"].'</strong>
                <p id="descripcio">'.$productos[$i]["descripcion"].'</p>
                <p id="preu">'.$productos[$i]["precio"].'<p id="simbol">€</p></p>
                <button id="comprar">Comprar</button>
            </div>';
            $estaForaDeHorari = TRUE;
        }
    }

    if ($estaForaDeHorari == FALSE) {
        echo "Estas fora dels horaris de menjar o no hi ha productes disponibles";
    }
};


function ofertaProductes() { 
    // Transforma el JSON en Arrays manipulables.
    $json = file_get_contents("../data/productes.json");
    $productos = json_decode($json, true);

    // Detecció del dia de la setmana actual.
    $diaActual = date("l");

    // Llista de productes que estan en oferta.
    $productes_En_Oferta = [];

    // Llista de productes que son ofertables avui.
    $productes_Ofertables_Avui = [];

    // Selecciona els productes d'avui i els demes els neteja.
    for ($i = 0; $i < count($productos); $i++) {
        if ($productos[$i]["diaOfertable"] == $diaActual) {
            $productes_Ofertables_Avui[] = $productos[$i];
        } else {
            $productos[$i]["dataOferta"] = "";
        }
    }

    // for ($i=0; $i < count($productes_Ofertables_Avui); $i++) { 
    //     echo $productes_Ofertables_Avui[$i]["id"] . "<br>";
    // }

    // echo "Productes ofertables avui: " . count($productes_Ofertables_Avui) . "<br>";



    // Compta els productes ofertats.
    $comptador_Productes_Ofertats_Avui = 0;
    for ($i=0; $i < count($productes_Ofertables_Avui); $i++) {
        if ($productes_Ofertables_Avui[$i]["dataOferta"]!=""){
            $comptador_Productes_Ofertats_Avui++;
        }
    }

    // echo "Productes ofertats: " . $comptador_Productes_Ofertats_Avui . "<br>";
    if (count($productes_Ofertables_Avui) != 0) {


    // Si ja hi ha 3 productes ofertats o tots els disponibles per sota de 3, retorna els que hi ha.
    if ($comptador_Productes_Ofertats_Avui == 3 or count($productes_Ofertables_Avui) == $comptador_Productes_Ofertats_Avui) {
        // echo "Ja hi ha 3 productes ofertats  o la mateixa quantitat de productes totals que ofertats" . "<br>";
        // Aqui acabaria la funcio.
        for ($i = 0; $i < count($productes_Ofertables_Avui); $i++) {
            if ($productes_Ofertables_Avui[$i]["dataOferta"]!=""){
                // echo '
                // <div class="producte-card" style="border: 1px solid black; padding: 20px; margin: 20px; background-color: #eee;">

                //     <div class="producte-header">
                //         <span class="producte-preu">
                //         ' . number_format($productes_Ofertables_Avui[$i]["precio"], 2, ',', '.') . ' €
                //         </span>
                //     </div>

                //     <h3 class="producte-nom">
                //     ' . htmlspecialchars($productes_Ofertables_Avui[$i]["nombre"]) . '
                //     </h3>

                //     <p class="producte-descripcio">
                //     ' . htmlspecialchars($productes_Ofertables_Avui[$i]["descripcion"]) . '
                //     </p>

                // </div>
                // ';
                $productes_En_Oferta [] = $productes_Ofertables_Avui[$i];
            }
        }
    }


    $productes_Per_Ofertar = 0;
    // Troba quants productes hi ha per ofertar fins a 3
    if (count($productes_Ofertables_Avui)<=3 and count($productes_Ofertables_Avui) >= (count($productes_Ofertables_Avui) - $comptador_Productes_Ofertats_Avui) ) {
        $productes_Per_Ofertar = count($productes_Ofertables_Avui) - $comptador_Productes_Ofertats_Avui;
        // echo "Productes per ofertar fins arribar: " . $productes_Per_Ofertar . "<br>";
    } else {
        $productes_Per_Ofertar = 3 - $comptador_Productes_Ofertats_Avui;
        if ($comptador_Productes_Ofertats_Avui < 3) {
            // echo "Productes per ofertar fins arribar: " . $productes_Per_Ofertar . "<br>";
        }
    }
    
    

    // Crear un array amb els productes del dia no ofertats.
    $totals_Sense_Ofertar = [];
    for ($i=0; $i < count($productes_Ofertables_Avui); $i++) { 
        if ($productes_Ofertables_Avui[$i]["dataOferta"]==""){
            $totals_Sense_Ofertar [] = $productes_Ofertables_Avui[$i];
        }
    }
    

    if ($productes_Per_Ofertar != 0) { 
        if (count($totals_Sense_Ofertar)==0) {echo "--<br>";} else {
            //Extreure una quantitat definida de indexs (la diferencia entre els ofertats y 3).
            // echo $totals_Sense_Ofertar . "<br>";
            // echo $productes_Per_Ofertar;
            if (gettype(array_rand($totals_Sense_Ofertar, $productes_Per_Ofertar)) == "integer" ) {
                $array_Indexos_Per_Ofertar = array_rand($totals_Sense_Ofertar, 1);
                // echo $totals_Sense_Ofertar[$array_Indexos_Per_Ofertar]["id"];
                $productes_En_Oferta [] = $totals_Sense_Ofertar[$array_Indexos_Per_Ofertar];
            }else{
                $array_Indexos_Per_Ofertar = array_rand($totals_Sense_Ofertar, $productes_Per_Ofertar);
                for ($i=0; $i < count($array_Indexos_Per_Ofertar); $i++) { 
                    // echo $totals_Sense_Ofertar[$array_Indexos_Per_Ofertar[$i]]["id"] . "<br>";
                    $productes_En_Oferta [] = $totals_Sense_Ofertar[$array_Indexos_Per_Ofertar[$i]];
                }
            }
        }
    }
    
    // Cambiar los productos en el propio array de productos
    $counter = 0;
    for ($i=0; $i < count($productos); $i++) { 
        if ($productes_En_Oferta[$counter]["id"] == $productos[$i]["id"]) {
            // echo $productos[$i]["id"] . "<br>";
            $productos[$i]["dataOferta"] = $diaActual;
            $counter++;
        }
    }
    // echo "<br>------------------------------------------------------------------------------<br>";








    // Actualitza el JSON amb les modificacions adients.
    $jsonActualizado = json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents("../data/productes.json", $jsonActualizado, LOCK_EX);




    // Buscar los productos ofertados y mostrarlos.
    foreach($productos as $producto) {
        if ($producto["dataOferta"] == $diaActual) {
            echo '
                <div class="producte-card" style="border: 1px solid black; padding: 20px; margin: 20px; background-color: #eee;">

                    <div class="producte-header">
                        <span class="producte-preu">
                        ' . number_format($producto["precio"], 2, ',', '.') . ' €
                        </span>
                    </div>

                    <h3 class="producte-nom">
                    ' . htmlspecialchars($producto["nombre"]) . '
                    </h3>

                    <p class="producte-descripcio">
                    ' . htmlspecialchars($producto["descripcion"]) . '
                    </p>

                </div>
                ';
        }
    }


} else{
    echo "No hi ha productes ofertables avui";
}
}


?>