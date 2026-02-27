<?php
require_once "Producto.php";

class ProductoBBDD
{
    private $conexion;

    public function __construct($host, $user, $pass, $bd)
    {
        try {
            $this->conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8", $user, $pass);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    // OBTENER PRODUCTOS
    public function obtenerProductos()
    {
        $stmt = $this->conexion->query("SELECT * FROM productos");
        $productos = array();

        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = new Producto(
                $fila["id"],
                $fila["nombre"],
                $fila["marca"],
                $fila["modelo"],
                $fila["precio"],
                $fila["stock"]
            );
        }
        return $productos;
    }

    // OBTENER STOCK
    public function obtenerStock($idproducto)
    {
        $stmt = $this->conexion->prepare("SELECT stock FROM productos WHERE id = :id");
        $stmt->execute([":id" => $idproducto]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ? $fila["stock"] : 0;
    }

    // AÑADIR AL CARRITO
    public function añadirAlCarrito($idusuario, $idproducto, &$sesionCarrito)
    {
        $stock = $this->obtenerStock($idproducto);
        $cantidadActual = isset($sesionCarrito[$idproducto]) ? $sesionCarrito[$idproducto]["cantidad"] : 0;

        if ($cantidadActual + 1 > $stock) {
            return "No quedan más productos en stock";
        }

        if (isset($sesionCarrito[$idproducto])) {
            $sesionCarrito[$idproducto]["cantidad"]++;
        } else {
            $sesionCarrito[$idproducto] = ["cantidad" => 1];
        }

        // Verificar si ya existe el producto en el carrito
        $stmt = $this->conexion->prepare("SELECT cantidad FROM carrito WHERE idusuario = :idusuario AND idproducto = :idproducto");
        $stmt->execute([":idusuario" => $idusuario, ":idproducto" => $idproducto]);

        if ($stmt->rowCount() > 0) {
            $update = $this->conexion->prepare("UPDATE carrito SET cantidad = cantidad + 1 WHERE idusuario = :idusuario AND idproducto = :idproducto");
            $update->execute([":idusuario" => $idusuario, ":idproducto" => $idproducto]);
        } else {
            $insert = $this->conexion->prepare("INSERT INTO carrito (idusuario, idproducto, cantidad) VALUES (:idusuario, :idproducto, 1)");
            $insert->execute([":idusuario" => $idusuario, ":idproducto" => $idproducto]);
        }

        return true;
    }

    // OBTENER CARRITO
    public function obtenerCarrito($idusuario)
    {
        $carrito = [];
        $stmt = $this->conexion->prepare("SELECT idproducto, cantidad FROM carrito WHERE idusuario = :idusuario");
        $stmt->execute([":idusuario" => $idusuario]);

        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $carrito[$fila["idproducto"]] = ["cantidad" => $fila["cantidad"]];
        }

        return $carrito;
    }

    // VACIAR CARRITO
    public function vaciarCarrito($idusuario, &$sesionCarrito)
    {
        $sesionCarrito = [];
        $stmt = $this->conexion->prepare("DELETE FROM carrito WHERE idusuario = :idusuario");
        $stmt->execute([":idusuario" => $idusuario]);
    }

    // ELIMINAR PRODUCTO DEL CARRITO
    public function eliminarProducto($idusuario, $idproducto, &$sesionCarrito)
    {
        // Eliminamos el producto del array de sesión
        unset($sesionCarrito[$idproducto]);

        // Preparamos la consulta SQL
        $sql = "DELETE FROM carrito 
            WHERE idusuario = :idusuario AND idproducto = :idproducto";
        $stmt = $this->conexion->prepare($sql);

        // Vinculamos los parámetros con bindParam
        $stmt->bindParam(':idusuario', $idusuario, PDO::PARAM_INT);
        $stmt->bindParam(':idproducto', $idproducto, PDO::PARAM_INT);

        // Ejecutamos la sentencia
        return $stmt->execute();
    }

// FINALIZAR COMPRA CON PDO + ROLLBACK
    public function finalizarCompra($carrito) {
        try {
            // Iniciar transacción
            $this->conexion->beginTransaction();
            $total = 0;
            foreach ($carrito as $idproducto => $item) {
                // Bloqueamos la fila mientras dure la transacción
                $stmt = $this->conexion->prepare(
                    "SELECT nombre, precio, stock 
                 FROM productos 
                 WHERE id = :id 
                 FOR UPDATE"
                );
                $stmt->execute([":id" => $idproducto]);
                $prod = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$prod) {
                    throw new Exception("Producto no encontrado.");
                }
                // Comprobar stock suficiente
                if ($item['cantidad'] > $prod['stock']) {
                    throw new Exception(
                        "Stock insuficiente de '{$prod['nombre']}'. Disponible: {$prod['stock']}"
                    );
                }
                // Restar stock
                $nuevoStock = $prod['stock'] - $item['cantidad'];
                $update = $this->conexion->prepare(
                    "UPDATE productos 
                 SET stock = :stock 
                 WHERE id = :id"
                );
                $update->execute([
                    ":stock" => $nuevoStock,
                    ":id" => $idproducto
                ]);
                $total += $prod['precio'] * $item['cantidad'];
            }
            // Si todo ha ido bien → commit
            $this->conexion->commit();
            return $total;
        }
        catch (Exception $e) {
            // Si algo falla → rollback
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            return "ERROR: " . $e->getMessage();
        }
    }

    // GESTIÓN DEL ADMIN con CRUD

    // Insertar nuevo producto
    public function insertarProducto($nombre, $marca, $modelo, $precio, $stock)
    {
        $sql = "INSERT INTO productos (nombre, marca, modelo, precio, stock)
            VALUES (:nombre, :marca, :modelo, :precio, :stock)";

        $stmt = $this->conexion->prepare($sql);

        // Vinculamos cada parámetro con bindParam
        $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':marca', $marca, PDO::PARAM_STR);
        $stmt->bindParam(':modelo', $modelo, PDO::PARAM_STR);
        $stmt->bindParam(':precio', $precio, PDO::PARAM_STR);
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);

        // Ejecutamos la consulta
        return $stmt->execute();
    }
    // Actualizar producto
    public function actualizarProducto($id, $nombre, $marca, $modelo, $precio, $stock)
    {
        $sql = "UPDATE productos 
            SET nombre = :nombre, marca = :marca, modelo = :modelo,
                precio = :precio, stock = :stock 
            WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        // Vinculamos los parámetros con bindParam
        $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':marca', $marca, PDO::PARAM_STR);
        $stmt->bindParam(':modelo', $modelo, PDO::PARAM_STR);
        $stmt->bindParam(':precio', $precio, PDO::PARAM_STR);
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Ejecutamos la sentencia
        return $stmt->execute();
    }
    // Eliminar producto
    public function eliminarProductoAdmin($idproducto) {
        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id", $idproducto, PDO::PARAM_INT);
        $stmt->execute();
    }

}
?>
