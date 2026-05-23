<?php

class conexionEstudiante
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

    // Obtener todos los estudiantes con su carrera
    public function obtenerEstudiantes()
    {
        return $this->conexion->query(
            "SELECT e.*, c.nombre AS nombre_carrera 
             FROM Estudiante e 
             INNER JOIN Carrera c ON e.id_carrera = c.id_carrera 
             ORDER BY e.apellido ASC, e.nombre ASC"
        );
    }

    // Obtener un estudiante por ID (para editar)
    public function seleccionarEstudiante($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query(
            "SELECT * FROM Estudiante WHERE id_estudiante = '$id'"
        );
    }

    

    // Insertar un nuevo estudiante
    public function insertarEstudiante($nombre, $apellido, $telefono, $email, $direccion, $id_carrera)
    {
        $nombre    = $this->conexion->real_escape_string($nombre);
        $apellido  = $this->conexion->real_escape_string($apellido);
        $telefono  = $this->conexion->real_escape_string($telefono);
        $email     = $this->conexion->real_escape_string($email);
        $direccion = $this->conexion->real_escape_string($direccion);
        $id_carrera = (int)$id_carrera;

        $sentencia = "INSERT INTO Estudiante (nombre, apellido, telefono, email, direccion, id_carrera) 
                      VALUES ('$nombre', '$apellido', '$telefono', '$email', '$direccion', $id_carrera)";

        return $this->conexion->query($sentencia);
    }

    // Eliminar un estudiante
    public function eliminarEstudiante($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("DELETE FROM Estudiante WHERE id_estudiante = '$id'");
    }

    // Modificar un estudiante
    public function modificarEstudiante($id, $nombre, $apellido, $telefono, $email, $direccion, $id_carrera)
    {
        $id        = $this->conexion->real_escape_string($id);
        $nombre    = $this->conexion->real_escape_string($nombre);
        $apellido  = $this->conexion->real_escape_string($apellido);
        $telefono  = $this->conexion->real_escape_string($telefono);
        $email     = $this->conexion->real_escape_string($email);
        $direccion = $this->conexion->real_escape_string($direccion);
        $id_carrera = (int)$id_carrera;

        $sentencia = "UPDATE Estudiante 
                      SET nombre = '$nombre',
                          apellido = '$apellido',
                          telefono = '$telefono',
                          email = '$email',
                          direccion = '$direccion',
                          id_carrera = $id_carrera
                      WHERE id_estudiante = '$id'";

        return $this->conexion->query($sentencia);
    }

    public function cerrarConexion()
    {
        $this->conexion->close();
    }

    public function buscarPorEmail($email) {
    $sql = "SELECT id_estudiante FROM Estudiante WHERE email = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}

public function existeNombreApellido($nombre, $apellido) {
    $sql = "SELECT id_estudiante FROM Estudiante 
            WHERE nombre = ? AND apellido = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("ss", $nombre, $apellido);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}
// AGREGAR estos métodos a la clase conexionEstudiante

public function obtenerMateriasElectivasEstudiante($id_estudiante) {
    $id_estudiante = $this->conexion->real_escape_string($id_estudiante);
    $resultado = $this->conexion->query("
        SELECT materias_electivas FROM Estudiante WHERE id_estudiante = '$id_estudiante'
    ");
    $fila = $resultado->fetch_assoc();
    return $fila ? explode(',', $fila['materias_electivas']) : [];
}

public function actualizarElectivasEstudiante($id_estudiante, $materias_ids) {
    $id_estudiante = (int)$id_estudiante;
    $materias_str = implode(',', $materias_ids);
    
    $sql = "UPDATE Estudiante SET materias_electivas = " . 
           ($materias_str ? "'$materias_str'" : "NULL") . 
           " WHERE id_estudiante = $id_estudiante";
    
    return $this->conexion->query($sql);
}
}
?>