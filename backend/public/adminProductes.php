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
    <?php require_once __DIR__ . '/../includes/headerAdmin.php'; ?>
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

            // Reorganizar índices del array
            // $productes = array_values($productes);

            $jsonActualitzat = json_encode($productesClon, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            file_put_contents($ruta, $jsonActualitzat);

            // Evitar reenviament del formulari.
            header("Location: " . $_SERVER["PHP_SELF"]);
            exit;
        }
    ?>
    <h1 id="titol"></h1>
    <p id="info"></p>
    <button id="comandes"></button>
    <button id="productes"></button>
    <div id="edicioONouProducte">
        <form>
            <h2>Crear producto</h2>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre">

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion"></textarea>

            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" value="0">

            <!--<label for="categoria">Categoría:</label>
            <select id="categoria" name="categoria">
                <option>Bocadillos</option>
                <option>Bebidas</option>
                <option>Comida</option>
                <option>Postres</option>
            </select>-->

            <label for="imagen">Imagen:</label>
            <input type="text" id="imagen" name="imagen">

            <label for="desayuno">Desayuno</label>
            <input type="checkbox" id="desayuno" name="franjas" value="desayuno">
            
            <label for="comida">Comida</label>
            <input type="checkbox" id="comida" name="franjas" value="comida">
            
            <label for="merienda">Merienda</label>
            <input type="checkbox" id="merienda" name="franjas" value="merienda">

            <label for="dia">Dia</label>
            <select id="dia" name="dia">
            <?php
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
            <button type="submit">Crear producto</button>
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