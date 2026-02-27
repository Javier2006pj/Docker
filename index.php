<?php
require_once "UsuarioBBDD.php";
session_start();
//guardamos la conexion con base de datos
$conexion = new UsuarioBBDD("bd","root","Ciclo2gs","prueba");

//si se logea el usuario
if (isset($_POST["email2"]) && isset($_POST["password2"])) {
//guardamos las variables
    $email = $_POST["email2"];
    $password = $_POST["password2"];

    // Creamos la conexión

    //validamos si esta
    if ($conexion->validarUsuario($email, $password)) {
        //cogemos justo el usuario que ha entrado
        $usuario = $conexion->getUsuario($email);
        $_SESSION["usuario"] = $usuario->nombre;// Cogemos el usuario por el email que ha puesto y comprobamos el nombre para la cabecera
        $_SESSION["id"] = $usuario->id;//tambien cogemos el id para la tienda y el carrito

        // entramos en la tienda
        header("Location: tienda.php");
        exit;
    } else {
        //si no esta en la base de datos
        echo "<h4>Email o contraseña incorrectos.</h4>";
    }
}

//si se ha registrado alguien
if (isset($_POST["enviar"])) {
    //recogemos su informacion
    $dni=$_POST["dni"];
    $apellidos=$_POST["apellidos"];
    $nombre=$_POST["nombre"];
    $email=$_POST["email"];
    $hash= password_hash($_POST["password"], PASSWORD_DEFAULT);//encriptamos

    //se almacena en la clase que esta con los mismos campos que en la base de datos
    $u=new Usuario($dni, $apellidos, $nombre, $email, $hash);
    //insertamos los campos
    $conexion->insertarUsuario($u);
}


echo "<h2>Inicia sesión</h2>";

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulario2</title>
</head>
<body>
<!-- El formulario -->
<form name="form2" method="post" action="index.php"><!-- Recargamos página y busca el post de email2 y password2 -->
    <p>
        <label for="email2">Email:</label>
        <input type="email" id="email2" required name="email2">
    </p>
    <p>
        <label for="password2"> Contraseña:</label>
        <input type="password" id="password2" required name="password2">
    </p>

    <p>
        <input type="submit" name="iniciar" id="iniciar">
    </p>

    <p>
        <label>Registro:</label>
        <a href="registro.php">Registrate aquí</a>
    </p>

    <p>
        <label>Tienda:</label>
        <a href="tienda.php">Ver la tienda</a>
    </p>

</form>
</body>
</html>

