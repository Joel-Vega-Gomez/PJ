<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/funcions.php';

if (isset($_SESSION["usuari"])) {
    header("Location: adminComandes.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina admin login</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
    <style>footer{position: fixed;width: 97%;bottom: 0;}</style>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <div id="adminLoginCard">
        <img src="" alt="" id="logo">
        <p id="info"></p>
        <form action="admin.php" method="post">
            <label for="usuari">Usuari</label>
            <input type="text" id="usuari" name="usuari">

            <label for="pass">Contrasenya</label>
            <input type="password" id="pass" name="pass">

            <input type="submit" name="enviar" value="enviar">
            <?php
                validarLogin();
            ?>
        </form>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>