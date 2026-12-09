<?php
    session_start(); require_once __DIR__ . '/../includes/funcions.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina Compra</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/tiquet.js"></script>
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
    <section id="catalegProductes">
        <h2 id="titol">Cataleg</h2>
        <p id="descripcioPrincipi">Pagina per emplenar el teu carreto.</p>
        
        <div id="carreto">
            <form action="finalitzacio.php" method="post">
                <input type="hidden" name="ticketPortable" id="ticketPortable">
                <h2>Carreto</h2>
                <button id="buidarCarreto" type="button">Vaciar</button>
                <table id="taulaTicket">
                </table>
                <p>Total: <strong id="totalTicket">0</strong></p>
                <strong id="preuCarreto"></strong>
                <button id="botoFinalitzar" type="submit">Finalitzar</button>
                <!-- Falta revisar que hi hagi TRs a la tuala, perque en cas contrari envia coses al localStorage que no
                son registres de la taula i no permet a la pagina de finalitació fer la animació bé -->
            </form>
        </div>

        <?php carregarProductes() ?>
    </section>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
