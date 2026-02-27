<?php
session_start();
require_once "ProductoBBDD.php";

// Crear objeto de tu clase (NO mysqli)
$bd = new ProductoBBDD("bd", "root", "Ciclo2gs", "prueba");

// Verificar carrito vacío
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    echo "<h2>No hay productos en el carrito.</h2>";
    echo "<a href='tienda.php'>Volver a la tienda</a>";
    exit;
}

// FINALIZAR COMPRA — devuelve total o un string con ERROR
$resultado = $bd->finalizarCompra($_SESSION['carrito']);

if (is_string($resultado)) {
    // Error → rollback hecho dentro de la clase
    echo "<h2>No se pudo completar la compra</h2>";
    echo "<p>$resultado</p>";
    echo "<a href='carrito.php'>Volver al carrito</a>";
    exit;
}

// Compra correcta
$total = $resultado;
$_SESSION['carrito'] = [];

echo "<h2>Compra finalizada</h2>";
echo "<h3>Total a pagar: $total €</h3>";
echo "<p>El carrito se ha vaciado.</p>";
echo "<a href='tienda.php'>Volver a la tienda</a>";
?>
