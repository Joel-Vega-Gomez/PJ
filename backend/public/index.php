<?php
    session_start();
    require_once __DIR__ . '/../config/config.php';
    require_once __DIR__ . '/../includes/funcions.php';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
    
    <title>Pàgina inici</title>
    <link rel="icon" type="image/png" href="fotos/logoPJZ.png">
    
</head>
<body>

    
    <?php
        if (isset($_SESSION["usuari"])) {
            require_once __DIR__ . '/../includes/headerAdmin.php';
        }else{
            require_once __DIR__ . '/../includes/header.php'; 
        }
    ?>

    <section id="infoInici">

        <p id="fraccioDelDia">
            <?php $hora = date('H:i');
                if ($hora >= ESMORZAR_INICI && $hora < ESMORZAR_FINAL) {
                    echo 'Esmorzar';
                } elseif ($hora >= DINAR_INICI && $hora < DINAR_FINAL) {
                    echo 'Dinar';
                } else {
                    echo 'Berenar';
                }
            ?>
        </p>

        <h1 id="titolInici">Energia entre classes</h1>

        <p id="descripcio">Entrepans, begudes, bolleria del dia i menjar calent. Demana desde qualsevol lloc i recull al mostrador.</p>
        
        <a href="compra.php">
            <button id="comprar">Tinc gana!</button>
        </a>
        
        <a href="#titolSeccioTargetes">
            <button id="veureOfertes">Ofertes, on?</button>
        </a>

    </section>
    
    <section id="seccioTargetes">

        <h2 id="titolSeccioTargetes">Ofertes</h2>

        <p id="descripcio" style="margin-left: 20px;">Productes ofertats avui de manera aleatoria</p>
        
        <?php
            ofertaProductes();
        ?>

    </section>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>