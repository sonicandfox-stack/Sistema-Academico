<?php
// === PROTECCIÓN DE LOGIN - Agregar al inicio de cada archivo ===

require_once 'ClaseLogin.php';

$login = new ClaseLogin();

if (!$login->estaLogueado()) {
    header("Location: login.php");
    exit();
}

// Opcional: Guardar si es director (para mostrar/ocultar botones)
$esDirector = $login->esDirector();

class conexionMateria
{
    private $host = "localhost";
    private $usuario = "root";
    private $password = "Fuego!Pan2025";
    private $bd = "cca_bd";
    private $puerto = "3306";
    private $conexion;

    public function __construct()
    {
        $this->conexion = new mysqli(
            $this->host,
            $this->usuario,
            $this->password,
            $this->bd,
            $this->puerto
        );

        if ($this->conexion->connect_error) {
            die("Error de conexión: " . $this->conexion->connect_error);
        }

        $this->conexion->set_charset("utf8mb4");
    }

    // ====================== CONSULTAR ======================

    // Obtener todas las materias con su carrera
    public function obtenerMaterias()
    {
        return $this->conexion->query(
            "SELECT m.*, c.nombre AS nombre_carrera 
             FROM Materia m 
             INNER JOIN Carrera c ON m.id_carrera = c.id_carrera 
             ORDER BY c.nombre ASC, m.nombre ASC"
        );
    }

    // Obtener una materia por ID (para editar)
    public function seleccionarMateria($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("SELECT * FROM Materia WHERE id_materia = '$id'");
    }

    // ====================== INSERTAR ======================

    // Insertar una nueva materia
    public function insertarMateria($nombre, $id_carrera)
    {
        $nombre     = $this->conexion->real_escape_string($nombre);
        $id_carrera = (int)$id_carrera;

        $sentencia = "INSERT INTO Materia (nombre, id_carrera) 
                      VALUES ('$nombre', $id_carrera)";

        return $this->conexion->query($sentencia);
    }

    // ====================== ELIMINAR ======================

    // Eliminar una materia
    public function eliminarMateria($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("DELETE FROM Materia WHERE id_materia = '$id'");
    }

    // ====================== MODIFICAR ======================

    // Modificar una materia
    public function modificarMateria($id, $nombre, $id_carrera)
    {
        $id         = $this->conexion->real_escape_string($id);
        $nombre     = $this->conexion->real_escape_string($nombre);
        $id_carrera = (int)$id_carrera;

        $sentencia = "UPDATE Materia 
                      SET nombre = '$nombre',
                          id_carrera = $id_carrera
                      WHERE id_materia = '$id'";

        return $this->conexion->query($sentencia);
    }

    // ====================== CERRAR CONEXIÓN ======================

    public function cerrarConexion()
    {
        $this->conexion->close();
    }

    public function existeMateria($nombre, $id_carrera) {
    $sql = "SELECT id_materia FROM Materia 
            WHERE nombre = ? AND id_carrera = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("si", $nombre, $id_carrera);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}

public function existeCarrera($id) {
    $sql = "SELECT id_carrera FROM Carrera WHERE id_carrera = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}
}
?>