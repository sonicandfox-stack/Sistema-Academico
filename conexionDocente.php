<?php

class conexionDocente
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


    // Obtener todos los docentes
    public function obtenerDocentes()
    {
        return $this->conexion->query("SELECT * FROM Docente ORDER BY apellido ASC, nombre ASC");
    }

    // Obtener un docente por ID (para editar)
    public function seleccionarDocente($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("SELECT * FROM Docente WHERE id_docente = '$id'");
    }

    // ====================== INSERTAR ======================

    // Insertar un nuevo docente
    public function insertarDocente($nombre, $apellido, $telefono, $email)
    {
        $nombre    = $this->conexion->real_escape_string($nombre);
        $apellido  = $this->conexion->real_escape_string($apellido);
        $telefono  = $this->conexion->real_escape_string($telefono);
        $email     = $this->conexion->real_escape_string($email);

        $sentencia = "INSERT INTO Docente (nombre, apellido, telefono, email) 
                      VALUES ('$nombre', '$apellido', '$telefono', '$email')";

        return $this->conexion->query($sentencia);
    }

    // ====================== ELIMINAR ======================

    // Eliminar un docente
    public function eliminarDocente($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("DELETE FROM Docente WHERE id_docente = '$id'");
    }

    // ====================== MODIFICAR ======================

    // Modificar un docente
    public function modificarDocente($id, $nombre, $apellido, $telefono, $email)
    {
        $id        = $this->conexion->real_escape_string($id);
        $nombre    = $this->conexion->real_escape_string($nombre);
        $apellido  = $this->conexion->real_escape_string($apellido);
        $telefono  = $this->conexion->real_escape_string($telefono);
        $email     = $this->conexion->real_escape_string($email);

        $sentencia = "UPDATE Docente 
                      SET nombre = '$nombre',
                          apellido = '$apellido',
                          telefono = '$telefono',
                          email = '$email'
                      WHERE id_docente = '$id'";

        return $this->conexion->query($sentencia);
    }

    // ====================== CERRAR CONEXIÓN ======================

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
    public function existeEmail($email) {
    $sql = "SELECT id_docente FROM Docente WHERE email = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}
}
?>