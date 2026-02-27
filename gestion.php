<?php
session_start();
require_once "ProductoBBDD.php";

$idusuario = $_SESSION["id"] ?? null;

// Comprobación ANTES de incluir cabecera
if ($idusuario != "33") {
    header("Location: index.php");
    exit;
}

require_once "cabecera.php";

$bd = new ProductoBBDD("bd", "root", "Ciclo2gs", "prueba");

$mensaje = "";

// Añadimos
if (isset($_POST["accion"]) && $_POST["accion"] === "insertar") {
    if ($bd->insertarProducto($_POST["nombre"], $_POST["marca"], $_POST["modelo"], $_POST["precio"], $_POST["stock"])) {
        $mensaje = "Producto añadido .";
    } else {
        $mensaje = "Error al añadir producto.";
    }
}

// Actualizamos producto
if (isset($_POST["accion"]) && $_POST["accion"] === "actualizar") {
    if ($bd->actualizarProducto($_POST["id"], $_POST["nombre"], $_POST["marca"], $_POST["modelo"], $_POST["precio"], $_POST["stock"])) {
        $mensaje = "Producto actualizado.";
    } else {
        $mensaje = "Error al actualizar producto.";
    }
}

// Obtenemos productos despues de hacerse todos los CRUD
$productos = $bd->obtenerProductos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
</head>
<body>
<h2>Gestión de Productos </h2>
<?php if ($mensaje) echo "<p><b>$mensaje</b></p>"; ?>

<h3>Añadir nuevo producto</h3>
<form method="post">
    <input type="hidden" name="accion" value="insertar">
    Nombre: <input type="text" name="nombre" required>
    Marca: <input type="text" name="marca" required>
    Modelo: <input type="text" name="modelo" required>
    Precio: <input type="number" step="0.01" name="precio" required>
    Stock: <input type="number" name="stock" required>
    <input type="submit" value="Añadir">
</form>


<h3>Productos</h3>
<table border="1" >
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Marca</th>
        <th>Modelo</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($productos as $p): ?>
        <tr>
            <!-- Formulario para actualizar -->
            <td><?= $p->__get('id') ?></td>
            <td>
                <form method="post" >
                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id" value="<?= $p->__get('id') ?>">
                    <input type="text" name="nombre" value="<?= $p->__get('nombre') ?>">
            </td>
            <td><input type="text" name="marca" value="<?= $p->__get('marca') ?>"></td>
            <td><input type="text" name="modelo" value="<?= $p->__get('modelo') ?>"></td>
            <td><input type="number" name="precio" value="<?= $p->__get('precio') ?>"></td>
            <td><input type="number" name="stock" value="<?= $p->__get('stock') ?>"></td>
            <td>
                <input type="submit" value="Actualizar">
                </form>

                <!-- Formulario para eliminar -->
                <form method="post" action="confirmar_eliminacion.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $p->__get('id') ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p><a href="tienda.php">Volver a la tienda</a></p>
</body>
</html>
