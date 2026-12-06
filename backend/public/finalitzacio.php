<?php require_once __DIR__ . '/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina Finalització</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
</head>
<body>
    <?php
    $ticket = $_POST['ticketPortable'];
    echo $ticket . "<br><br><br>";
    // echo $_POST;
    ?>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <h2 id="titol"></h2>
    <p id="descripcio"></p>

    <div id="resumTicketContainer">
        <p id="resumTicket"></p>
        <p id="dataIHora"></p>
        <table id="taulaTicket">
            <tr>
                <th>Prohucte</th>
                <th>Quantitat</th>
                <th>Preu</th>
                <th>Subtotal</th>
            </tr>
            <!-- tr*3>td#producte+td#quantitat+td#preu+td#subtotal -->
            <tr>
                <td id="producte"></td>
                <td id="quantitat"></td>
                <td id="preu"></td>
                <td id="subtotal"></td>
            </tr>
            <tr>
                <td id="producte"></td>
                <td id="quantitat"></td>
                <td id="preu"></td>
                <td id="subtotal"></td>
            </tr>
            <tr>
                <td id="producte"></td>
                <td id="quantitat"></td>
                <td id="preu"></td>
                <td id="subtotal"></td>
            </tr>
        </table>
    </div>

    <form id="formulariDadesComprador">
        <label for="nombre">Nom complet</label>
        <input type="text" id="nombre" name="nombre" required>
        
        <label for="telefono">Telefon</label>
        <input type="tel" id="telefono" name="telefono" required>

        <label for="correu">Correu electronic</label>
        <input type="email" id="correu" name="correu" required>

        <button type="submit">Confirmar comanda</button>
    </form>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>