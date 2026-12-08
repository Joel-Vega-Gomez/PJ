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
};





function crearOEditar() {

    // Sirve para crear un producto nuevo.

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviar"])) {
        
        $idRecibido = $_POST["enviar"];

        $ruta = __DIR__ . "/../data/productes.json";
        $json = file_get_contents($ruta);
        $productes = json_decode($json, true);

        $editarProducto = false;

        for ($i=0; $i < count($productes); $i++) { 
            if ($idRecibido == $productes[$i]["id"]){
                $editarProducto = true;
            }
        }

        if ($editarProducto == true) {
            $productosNuevos = [];

            $imagen = $_FILES["imagen"]["name"];

            $imagenJSON;
            for ($i=0; $i < count($productes); $i++) { 
                if ($idRecibido == $productes[$i]["id"]){
                    // $productosNuevos[] = $productes[$i];
                    // $productosNuevos[] = $productes[$i];
                    $imagenJSON = $productes[$i]["imagen"];
                }
            }

    
            $imatgeDefinitiva;
            if ($imagen == "") {
                $imatgeDefinitiva = $imagenJSON;
                // Este es el caso en que la imagen no se ha canviado, es decir se lee la ruta acutal del productes.json.
                // y se pone aqui de nuevo
            } else {
                // Este es el caso donde la imagen si ha canviado, se pone la nueva ruta y se hace el move files.
                $imatgeDefinitiva = "fotos/fotosProductes/" . $imagen;
            }

            $algo = [
                "id" => $idRecibido,
                "nombre" => $_POST["nombre"],
                "descripcion" => $_POST["descripcion"],
                "precio" => $_POST["precio"],
                "franja-horaria" => $_POST["franja"],
                "imagen" => $imatgeDefinitiva,
                "diaOfertable" => $_POST["dia"],
                "dataOferta" => ""
            ];


            for ($i=0; $i < count($productes); $i++) { 
                if ($idRecibido == $productes[$i]["id"]){
                    $productosNuevos [] = $algo;
                } else {
                    $productosNuevos [] = $productes[$i];
                }

            }

            move_uploaded_file($_FILES["imagen"]["tmp_name"], $imatgeDefinitiva);
            







            $jsonActualitzat = json_encode($productosNuevos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            file_put_contents($ruta, $jsonActualitzat);

            // Evitar reenviament del formulari.
            header("Location: " . $_SERVER["PHP_SELF"]);
            exit;


        } else {
            $ruta2 = __DIR__ . "/../data/controlIdentificacio.json";
            $json2 = file_get_contents($ruta2);
            $aaaa = json_decode($json2, true);

            $rutaImagen = "fotos/fotosProductes/" . $_FILES["imagen"]["name"];
            move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaImagen);

            $idNuevo = (int) substr($productes[count($productes)-1]["id"], 1) + 1;

            if ($idNuevo > $aaaa["ultimoIdRegistrado"]) {
                $cosaNueva = [
                    "ultimoIdRegistrado" => $idNuevo
                ];
                $algo = [
                    "id" => "p".$idNuevo,
                    "nombre" => $_POST['nombre'],
                    "descripcion" => $_POST['descripcion'],
                    "precio" => $_POST['precio'],
                    "franja-horaria" => $_POST['franja'],
                    "imagen" => $rutaImagen,
                    "diaOfertable" => $_POST['dia'],
                    "dataOferta" => ""
                    ];
            }else{
                $cosaNueva = [
                    "ultimoIdRegistrado" => $aaaa["ultimoIdRegistrado"] + 1
                ];
                $algo = [
                    "id" => "p" . ($aaaa["ultimoIdRegistrado"] + 1),
                    "nombre" => $_POST['nombre'],
                    "descripcion" => $_POST['descripcion'],
                    "precio" => $_POST['precio'],
                    "franja-horaria" => $_POST['franja'],
                    "imagen" => $rutaImagen,
                    "diaOfertable" => $_POST['dia'],
                    "dataOferta" => ""
                ];
            }

            $productes[] = $algo;
            
            $jsonActualitzat = json_encode($productes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            file_put_contents($ruta, $jsonActualitzat);

            $jsonActualitzat2 = json_encode($cosaNueva, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            file_put_contents($ruta2, $jsonActualitzat2);

            // Evitar reenviament del formulari.
            header("Location: " . $_SERVER["PHP_SELF"]);
            exit;
        }

    }








    // Recibe un ID i lo elimina de  prodcutos
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["idProducte"])) {
        // Id de producte pasat per parametre.
        $idProducte = $_POST["idProducte"];

        $ruta = __DIR__ . "/../data/productes.json";
        $json = file_get_contents($ruta);
        $productes = json_decode($json, true);

        $productesClon = [];

        // Recorre els productes troba el id coincident i l'elimina.
        foreach ($productes as $indice => $producte) {
            if ($producte["id"] != $idProducte){
                $productesClon[] = $producte;
            }
        }

        $jsonActualitzat = json_encode($productesClon, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($ruta, $jsonActualitzat);

        // Evitar reenviament del formulari.
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
        
    }
}




function elimianar() {

    function mirarDia() {
        date_default_timezone_set('Europe/Madrid');
            $diaActual = date("l");
            $dias = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            foreach ($dias as $dia) {
                if ($diaActual == $dia) {
                    echo '<option value="'.$dia.'" selected>'.$dia.'</option>';
                }else{
                    echo '<option value="'.$dia.'">'.$dia.'</option>';
                }
            }
    }

    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar"])) {
        $ruta = __DIR__ . "/../data/productes.json";
        $json = file_get_contents($ruta);
        $productes = json_decode($json, true);


        $idProducte =  $_POST["editar"];
        for ($i=0; $i < count($productes); $i++) { 
            if ($productes[$i]["id"] == $idProducte) {
                $nombre = $productes[$i]["nombre"];
                $descripcion = $productes[$i]["descripcion"];
                $precio = $productes[$i]["precio"];
                $imagen = $productes[$i]["imagen"];
                $franjaHoraria = $productes[$i]["franja-horaria"];
                $diaPasat = $productes[$i]["diaOfertable"];
            }
        }

        echo '
            <form method="POST" enctype="multipart/form-data">
                <h2>Crear producto</h2>

                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="' . $nombre . '">

                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion">' . $descripcion . '</textarea>

                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio"  value="' . $precio . '">';


                echo '
                    <label for="imagen">Imagen:</label>
                    <input type="file" id="imagen" name="imagen" value="' . $imagen . '">
                    <img src="' . $imagen . '"/>
                ';


                $franjes = ['esmorzar', 'dinar', 'berenar'];
                foreach ($productes as $producte) {
                    if ($producte["id"] == $idProducte) {
                        $algo = $producte["franja-horaria"];
                    }
                }

                foreach ($franjes as $franja) {
                    if ($franja == $algo) {
                        echo '
                            <label for="' . $franja . '">' . $franja . '</label>
                            <input type="radio" id="' . $franja . '" name="franja" value="' . $franja . '" checked>
                        ';
                    } else {
                        echo '
                            <label for="' . $franja . '">' . $franja . '</label>
                            <input type="radio" id="' . $franja . '" name="franja" value="' . $franja . '">
                        ';
                    }
                }

                echo '
                <label for="dia">Dia</label>
                <select id="dia" name="dia">';
                    $dias = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    foreach ($dias as $dia) {
                        if ($diaPasat == $dia) {
                            echo '<option value="'.$dia.'" selected>'.$dia.'</option>';
                        }else{
                            echo '<option value="'.$dia.'">'.$dia.'</option>';
                        }
                    }
                echo '
                </select>
                <button type="submit" name="enviar" value="' . $idProducte . '">Crear producto</button>
            </form>
        ';
        
        // $jsonActualitzat = json_encode($productesClon, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        // file_put_contents($ruta, $jsonActualitzat);

        // // Evitar reenviament del formulari.
        // header("Location: " . $_SERVER["PHP_SELF"]);
        // exit;

    } else {
        echo '
            <form method="POST" enctype="multipart/form-data">
                <h2>Crear producto</h2>

                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre">

                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion"></textarea>

                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio" value="0">

                <label for="imagen">Imagen:</label>
                <input type="file" id="imagen" name="imagen">

                <label for="esmorzar">Esmorzar</label>
                <input type="radio" id="esmorzar" name="franja" value="esmorzar">

                <label for="dinar">Dinar</label>
                <input type="radio" id="dinar" name="franja" value="dinar">

                <label for="berenar">Berenar</label>
                <input type="radio" id="berenar" name="franja" value="berenar">

                <label for="dia">Dia</label>
                <select id="dia" name="dia">';
                    date_default_timezone_set('Europe/Madrid');
                    $diaActual = date("l");
                    $dias = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    foreach ($dias as $dia) {
                        if ($diaActual == $dia) {
                            echo '<option value="'.$dia.'" selected>'.$dia.'</option>';
                        }else{
                            echo '<option value="'.$dia.'">'.$dia.'</option>';
                        }
                    }
                echo '
                </select>
                <button type="submit" name="enviar" value="' . $idProducte . '">Crear producto</button>
            </form>
        ';

        // // Evitar reenviament del formulari.
        // header("Location: " . $_SERVER["PHP_SELF"]);
        // exit;
    }
}

?>