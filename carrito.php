<?php
session_start();
require_once "ProductoBBDD.php";
require_once "cabecera.php";

// Si no hay sesión, no se puede ver el carrito
if (!isset($_SESSION["usuario"]) || !isset($_SESSION["id"])) {
    echo "<h3>⚠️ Debes iniciar sesión para ver tu carrito.</h3>";
    echo "<p><a href='index.php'>Iniciar sesión</a></p>";
    exit;
}

$idusuario = $_SESSION["id"];
$bd = new ProductoBBDD("bd", "root", "Ciclo2gs", "prueba");

// Solo crear o cargar el carrito si el usuario está logueado
if (isset($_SESSION["usuario"])) {
    if (!isset($_SESSION["carrito"])) {
        $_SESSION["carrito"] = $bd->obtenerCarrito($idusuario);
    }
}

// Cargar productos desde la base de datos
$productos = $bd->obtenerProductos();

// Eliminar producto
if (isset($_POST['eliminar'])) {
    $idproducto = $_POST['eliminar'];
    $bd->eliminarProducto($idusuario, $idproducto, $_SESSION['carrito']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Vaciar carrito
if (isset($_POST['vaciar_carrito'])) {
    $bd->vaciarCarrito($idusuario, $_SESSION['carrito']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

//Crear mapa de productos por ID
$mapaProductos = [];
foreach ($productos as $prod) {
    $mapaProductos[$prod->__get("id")] = $prod;
}

//Construir carrito para mostrar
$carritoAgrupado = [];
foreach ($_SESSION['carrito'] as $idproducto => $item) {
    if (isset($mapaProductos[$idproducto])) {
        $prod = $mapaProductos[$idproducto];
        $carritoAgrupado[$idproducto] = [
            'nombre'   => $prod->__get("nombre"),
            'marca'    => $prod->__get("marca"),
            'modelo'   => $prod->__get("modelo"),
            'precio'   => $prod->__get("precio"),
            'cantidad' => $item['cantidad']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu carrito</title>
</head>
<body>
<h2>Carrito</h2>
<h2>Productos en el carrito</h2>

<?php if (empty($carritoAgrupado)): ?>
    <p>No hay productos en el carrito.</p>
    <p><a href="tienda.php">Volver a la tienda</a></p>
<?php else: ?>
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Precio (€)</th>
            <th>Cantidad</th>
            <th>Eliminar</th>
        </tr>

        <?php foreach ($carritoAgrupado as $id => $p): ?>
            <tr>
                <td><?= $p['nombre'] ?></td>
                <td><?= $p['marca'] ?></td>
                <td><?= $p['modelo'] ?></td>
                <td><?= $p['precio'] ?></td>
                <td><?= $p['cantidad'] ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('¿Seguro que deseas eliminar este producto del carrito?');">
                        <input type="hidden" name="eliminar" value="<?= $id ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <form method="post">
        <button type="submit" name="vaciar_carrito">Vaciar carrito</button>
    </form>

    <p><a href="tienda.php">Volver a la tienda</a></p>
    <p><a href="compra.php">Finalizar compra</a></p>
<?php endif; ?>

</body>
</html>

