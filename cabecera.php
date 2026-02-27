<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<?php
require_once "Producto.php";

//cabecera
//Le damos la bienvenida al usuario
if (isset($_SESSION["id"])) {
    $idusuario = $_SESSION["id"];
}


if (isset($_SESSION["usuario"])) {
    if ($idusuario == "15"){
        echo "<h2>Querido " . $_SESSION["usuario"] . " disfruta de su estancia</h2>";

    }
    else{
        echo "<h2>Buenos dias, " . $_SESSION["usuario"] . "</h2>";

    }
} else {
    echo "<h2>No has iniciado sesión.</h2>";
}

?>
<!-- Botón para ir a logout -->
<form name="form3" method="post" action="logout.php">
    <input type="submit" name="submit" id="submit" value="Cerrar Sesión">
</form>

</body>
</html>