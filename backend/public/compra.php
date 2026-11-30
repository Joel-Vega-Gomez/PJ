<?php require_once __DIR__ . '/../includes/funcions.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina Compra</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <section id="catalegProductes">
        <h2 id="titol">Cataleg</h2>
        <p id="descripcio">Pagina per emplenar el teu carreto.</p>
        
        <div id="carreto" style="border: 1px solid black; float: right;">
            <h2>Carreto</h2>
            <p>Vaciar</p>
            <table>
                <tr>
                    <img src="" alt="">
                    <strong id="nomProducte"></strong>
                    <strong id="preuFila"></strong>
                    <p id="preuProducte"></p>
                    <button id="botoMenys">-</button>
                    <button id="botoMes">+</button>
                    <button id="botoBuidar">Brossa</button>
                </tr>
            </table>
            <p>Total</p>
            <strong id="preuCarreto"></strong>
            <button id="botoFinalitzar">Finalitzar</button>
        </div>

        <?php carregarProductes() ?>
    </section>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
