<?php
echo "<h2>Registrate</h2>";

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulario</title>
</head>
<body>
<!-- Guarda los datos como post  -->
<form name="form1" method="post" action="index.php"><!--Nos lleva al login-->
    <p>
        <label for="dni">Dni:</label>
        <input type="text" id="dni" required name="dni">
    </p>
    <p>
        <label for="apellidos"> Apellidos:</label>
        <input type="text" id="apellidos" required name="apellidos">
    </p>

    <p>
        <label for="nombre"> Nombre:</label>
        <input type="text" id="nombre" required name="nombre"">
    </p>

    <p>
        <label for="email"> Email:</label>
        <input type="email" id="email" required name="email">
    </p>
    <p>
        <label for="password"> Contraseña:</label>
        <input type="password" id="password" required name="password">
    </p>
    <p>
        <input type="submit" name="enviar" id="enviar">
        <!--Lo guardamos como enviar-->
    </p>
    <p>
        <label>Inicio:</label>
        <a href="index.php">Volver al login</a>
    </p>
</form>
</body>
</html>
