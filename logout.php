<?php
session_start();

// Si no hay sesión, redirigimos directamente
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

// Si pulsa SÍ
if (isset($_POST["si"])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

// Si pulsa NO
if (isset($_POST["no"])) {
    header("Location: tienda.php"); // o donde quieras volver
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cerrar sesión</title>
</head>
<body>

<h2>¿Seguro que quieres cerrar sesión?</h2>

<form method="post">
    <input type="submit" name="si" value="Sí">
    <input type="submit" name="no" value="No">
</form>

</body>
</html>
