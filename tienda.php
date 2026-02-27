<?php
session_start();
require_once "ProductoBBDD.php";
require_once "cabecera.php";

// Crear conexión con la base de datos PDO
$bd = new ProductoBBDD("bd", "root", "Ciclo2gs", "prueba");

// Obtener productos desde la base de datos
$productos = $bd->obtenerProductos();

// Variables
$mensaje = "";
$idusuario = $_SESSION["id"] ?? null;

// Si está logueado y es id=33
//le ofreceremos ir a una pagina muy especial
if (isset($_SESSION["usuario"]) && $idusuario == "33") {
    echo "<h1><a href='gestion.php'>Gestiona los productos " . $_SESSION["usuario"] . "</a></h1>";
}

// Si el usuario está logueado, inicializamos carrito si no existe
if ($idusuario && !isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = $bd->obtenerCarrito($idusuario);
}

// Si se intenta añadir producto
if (isset($_POST["add"])) {
    if (!isset($_SESSION["usuario"])) {
        $mensaje = "Inicia sesión anda.";
    } else {
        $idproducto = $_POST["add"];
        $resultado = $bd->añadirAlCarrito($idusuario, $idproducto, $_SESSION["carrito"]);
        if ($resultado !== true) {
            $mensaje = $resultado;
        } else {
            $mensaje = "Producto añadido";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de coches</title>
</head>
<body>
<h2>Tienda</h2>
<h2>Compra nuestros coches</h2>

<?php
//si se añade algo mostramos el mensaje segun lo que haya pasado
if ($mensaje !== "") {
    echo "<p>$mensaje</p>";
}
?>

<table border="1">
    <tr>
        <th>Nombre</th>
        <th>Marca</th>
        <th>Modelo</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Añadir al carrito</th>
    </tr>

    <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= $p->__get("nombre") ?></td>
            <td><?= $p->__get("marca") ?></td>
            <td><?= $p->__get("modelo") ?></td>
            <td><?= $p->__get("precio") ?></td>
            <td><?= $p->__get("stock") ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="add" value="<?= /*Cogemos el id del producto*/$p->__get("id") ?>">
                    <input type="submit" value="Añadir al carrito">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p><a href="carrito.php">Ver carrito</a></p>

</body>
</html>