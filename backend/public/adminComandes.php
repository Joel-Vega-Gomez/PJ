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
    <title>Pàgina Admin, Comandes</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
</head>
<body id="boyComandes">
    <?php require_once __DIR__ . '/../includes/headerAdmin.php'; ?>
    <h1 id="titol"></h1>
    <p id="info"></p>
    <a href="adminProductes.php"><button id="productesCataleg">Cataleg</button></a>
    <?php mostrarTickets() ?>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>