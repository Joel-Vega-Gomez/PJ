<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["comandaJSON"])) {

    $json = $_POST["comandaJSON"];

    $ruta = __DIR__ . "/../data/comandes.json";

    // Llegir les comandes actuals
    $comandes = json_decode(file_get_contents($ruta), true);

    // Calcular el següent identificador
    $id = 0;

    foreach ($comandes as $comanda) {
        if ($comanda["id"] >= $id) {
            $id = $comanda["id"] + 1;
        }
    }

    // Convertir el JSON rebut
    $novaComanda = json_decode($json, true);

    // Afegir identificador
    $novaComanda["id"] = $id;

    // Afegir la nova comanda
    $comandes[] = $novaComanda;

    // Guardar les comandes
    file_put_contents(
        $ruta,
        json_encode($comandes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    
    // Redirigir per evitar reenviar el formulari amb F5
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
    
}

require_once __DIR__ . '/../config/config.php'; 

?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina Finalització</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/comanda.js"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
</head>
<body>
    <?php
        if (isset($_SESSION["usuari"])) {
            require_once __DIR__ . '/../includes/headerAdmin.php';
        }else{
            require_once __DIR__ . '/../includes/header.php'; 
        }
    ?>
    <img id="tickComandes" src="fotos/tickComandes.png" alt="tickComandes.png" class="hiden animar">
    <section id="crearComanda" class="hiden">
        <h2 id="titol">Revisa la teva Comanda</h2>

        <div id="comandaContainer" style="border: 1px solid black;">
            <table id="taulaComanda">
                <tr>
                    <td>Producte</td>
                    <td>Preu</td>
                    <td>Quantitat</td>
                    <td>Total</td>
                </tr>
                <?php
                $ticket = $_POST['ticketPortable'];
                echo $ticket;
                ?>
            </table>
        </div>

        <form id="formulariDadesComprador" method="POST">
            <input type="hidden" id="comandaJSON" name="comandaJSON">

            <label for="nombre">Nom complet</label>
            <input type="text" id="nombre" name="nombre" value="" required>
            
            <label for="telefono">Telefon</label>
            <input type="tel" id="telefono" name="telefono" required>

            <label for="correu">Correu electronic</label>
            <input type="email" id="correu" name="correu" required>

            <button type="submit" id="enviar">Confirmar comanda</button>
        </form>
    </section>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>