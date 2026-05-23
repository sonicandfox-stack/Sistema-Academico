<?php

class conexionInscripcion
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

    // Obtener todas las inscripciones con información completa
    public function obtenerInscripciones()
    {
        return $this->conexion->query(
            "SELECT i.id_inscripcion, i.fecha_inscripcion,
                    e.nombre AS nombre_estudiante, 
                    e.apellido AS apellido_estudiante,
                    m.nombre AS nombre_materia,
                    g.num_grupo,
                    g.ciclo,
                    d.nombre AS nombre_docente,
                    d.apellido AS apellido_docente,
                    c.nombre AS nombre_carrera
             FROM Inscripcion i
             INNER JOIN Estudiante e ON i.id_estudiante = e.id_estudiante
             INNER JOIN Grupo g ON i.id_grupo = g.id_grupo
             INNER JOIN Materia m ON g.id_materia = m.id_materia
             INNER JOIN Docente d ON g.id_docente = d.id_docente
             INNER JOIN Carrera c ON e.id_carrera = c.id_carrera
             ORDER BY i.fecha_inscripcion DESC, e.apellido ASC"
        );
    }

    // Obtener una inscripción por ID (para editar)
    public function seleccionarInscripcion($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("SELECT * FROM Inscripcion WHERE id_inscripcion = '$id'");
    }

    // ====================== INSERTAR ======================

    // Insertar una nueva inscripción
    public function insertarInscripcion($id_grupo, $id_estudiante)
    {
        $id_grupo     = (int)$id_grupo;
        $id_estudiante = (int)$id_estudiante;

        $sentencia = "INSERT INTO Inscripcion (id_grupo, id_estudiante) 
                      VALUES ($id_grupo, $id_estudiante)";

        return $this->conexion->query($sentencia);
    }

    // ====================== ELIMINAR ======================

    // Eliminar una inscripción
    public function eliminarInscripcion($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("DELETE FROM Inscripcion WHERE id_inscripcion = '$id'");
    }

    public function existeInscripcion($id_grupo, $id_estudiante) {
    $sql = "SELECT id_inscripcion 
            FROM Inscripcion 
            WHERE id_grupo = ? AND id_estudiante = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("ii", $id_grupo, $id_estudiante);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}

    // ====================== CERRAR CONEXIÓN ======================

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
}
?>