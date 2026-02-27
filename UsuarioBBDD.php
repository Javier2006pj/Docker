<?php
require_once("Usuario.php");

class UsuarioBBDD {
    private $conexion;

    public function __construct($host, $user, $pass, $bd) {
        $dsn = "mysql:host=$host;dbname=$bd;charset=utf8mb4";
        try {
            $this->conexion = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
            ]);
        } catch (PDOException $e) {
            die("Error al conectar: " . $e->getMessage());
        }
    }

    // Comprobar repetidos
    public function comprobarRepetido($dni, $email) {
        $sql = "SELECT id FROM usuarios WHERE  email = :email";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Insertar usuario
    public function insertarUsuario($usuario) {
        if ($this->comprobarRepetido($usuario->dni, $usuario->email)) {
            echo "<h4>Error: El dni o el email ya están registrados.</h4>";
            return;
        }

        $sql = "INSERT INTO usuarios (dni, apellidos, nombre, email, password)
                VALUES (:dni, :apellidos, :nombre, :email, :password)";
        $stmt = $this->conexion->prepare($sql);

        // Variables intermedias para bindParam
        $dni = $usuario->dni;
        $apellidos = $usuario->apellidos;
        $nombre = $usuario->nombre;
        $email = $usuario->email;
        $password = $usuario->password;
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':apellidos', $apellidos);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        $usuario->setId($this->conexion->lastInsertId());
        echo "<h4>Se ha registrado</h4>";
    }

    // Obtener usuario por email
    public function getUsuario($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->conexion->prepare($sql);
        // Bind
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $fila = $stmt->fetch();
        if (!$fila) {
            return null;
        }
        $u = new Usuario($fila->dni, $fila->apellidos, $fila->nombre, $fila->email, $fila->password);
        $u->setId($fila->id);
        return $u;
    }

    // Validar usuario
    public function validarUsuario($email, $password) {
        $usuario = $this->getUsuario($email);
        if ($usuario != null) {
            return password_verify($password, $usuario->password);
        }
        return false;
    }
}
?>
