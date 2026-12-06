<?php require_once __DIR__ . '/../includes/funcions.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina Compra</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/tiquet.js"></script>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <section id="catalegProductes">
        <h2 id="titol">Cataleg</h2>
        <p id="descripcio">Pagina per emplenar el teu carreto.</p>
        
        <div id="carreto" style="border: 1px solid black; float: right;">
            <form action="finalitzacio.php" method="post">
                <h2>Carreto</h2>
                <button id="buidarCarreto" type="button">Vaciar</button>
                <table id="taulaTicket">
                    <input type="hidden" name="ticketPortable" id="ticketPortable">
                </table>
                <p>Total: <strong id="totalTicket">0</strong></p>
                <strong id="preuCarreto"></strong>
                <button id="botoFinalitzar" type="submit">Finalitzar</button>
            </form>
        </div>

        <?php carregarProductes() ?>
    </section>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
