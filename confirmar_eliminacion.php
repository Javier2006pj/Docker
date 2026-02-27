<?php
session_start();
require_once "ProductoBBDD.php";

// Solo admin puede entrar
if (!isset($_SESSION["id"]) || $_SESSION["id"] != 15) {
    header("Location: index.php");
    exit;
}

$bd = new ProductoBBDD("bd", "root", "Ciclo2gs", "prueba");

// Verificar que recibimos el ID del producto
if (!isset($_POST['id'])) {
    echo "<h3>ID de producto no válido.</h3>";
    echo '<p><a href="gestion.php">Volver a gestión</a></p>';
    exit;
}

$idProducto = $_POST['id'];

// Procesar confirmación
if (isset($_POST['si'])) {
    $bd->eliminarProductoAdmin($idProducto);
    header("Location: gestion.php");
    exit;
}

if (isset($_POST['no'])) {
    header("Location: gestion.php");
    exit;
}
?>

<h2>¿Seguro que quieres eliminarlo?</h2>
<form method="post" action="confirmar_eliminacion.php">
    <input type="hidden" name="id" value="<?= htmlspecialchars($idProducto) ?>">
    <input type="submit" name="si" value="Si">
    <input type="submit" name="no" value="No">
</form>