<?php require_once __DIR__ . '/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina admin login</title>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <div id="adminLoginCard">
        <img src="" alt="" id="logo">
        <p id="info"></p>
        <form>
            <label for="usuari">Usuari</label>
            <input type="text" id="usuari" name="usuari">

            <label for="pass">Contrasenya</label>
            <input type="password" id="pass" name="pass">

            <input type="submit" value="Enviar">
        </form>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>