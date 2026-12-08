<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/funcions.php';
if (!isset($_SESSION["usuari"])) {
    header("Location: admin.php");
}
tancarSessio();
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Pàgina Admin, Productes</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/cataleg.js"></script>
</head>

<body>
    <?php        
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviar"])) {

    $ruta = __DIR__ . "/../data/productes.json";
    $json = file_get_contents($ruta);
    $productes = json_decode($json, true);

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
    ?>

    <?php require_once __DIR__ . '/../includes/headerAdmin.php'; ?>
    <h1 id="titol"></h1>
    <p id="info"></p>
    <a href="adminComandes.php"><button id="comandes">Comandes</button></a>
    <div id="edicioONouProducte">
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
            <select id="dia" name="dia">
                <?php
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
                ?>
            </select>
            <button type="submit" name="enviar">Crear producto</button>
        </form>
    </div>
    <div id="cataleg">
        <table>
            <tr>
                <th>Nom</th>
                <th>Preu</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
            <?php mostrarProductes() ?>
        </table>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>