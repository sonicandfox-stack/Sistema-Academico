<?php

class conexionCalificacion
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

    // Obtener todas las calificaciones con información completa
    public function obtenerCalificaciones()
    {
        return $this->conexion->query(
            "SELECT ca.id_calificacion, ca.id_inscripcion, ca.nombre_actividad, ca.nota, ca.fecha_registro,
                    e.nombre AS nombre_estudiante, 
                    e.apellido AS apellido_estudiante,
                    m.nombre AS nombre_materia,
                    g.num_grupo,
                    g.ciclo
             FROM Calificacion ca
             INNER JOIN Inscripcion i ON ca.id_inscripcion = i.id_inscripcion
             INNER JOIN Estudiante e ON i.id_estudiante = e.id_estudiante
             INNER JOIN Grupo g ON i.id_grupo = g.id_grupo
             INNER JOIN Materia m ON g.id_materia = m.id_materia
             ORDER BY e.apellido ASC, ca.fecha_registro DESC"
        );
    }

    // Obtener calificaciones de una inscripción específica
    public function obtenerCalificacionesPorInscripcion($id_inscripcion)
    {
        $id_inscripcion = $this->conexion->real_escape_string($id_inscripcion);
        return $this->conexion->query(
            "SELECT * FROM Calificacion 
             WHERE id_inscripcion = '$id_inscripcion' 
             ORDER BY fecha_registro ASC"
        );
    }

    // Obtener una calificación por ID (para editar)
    public function seleccionarCalificacion($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("SELECT * FROM Calificacion WHERE id_calificacion = '$id'");
    }

    // ====================== INSERTAR ======================

    // Insertar una nueva calificación
    public function insertarCalificacion($id_inscripcion, $nombre_actividad, $nota)
    {
        $id_inscripcion     = (int)$id_inscripcion;
        $nombre_actividad   = $this->conexion->real_escape_string($nombre_actividad);
        $nota               = (float)$nota;

        $sentencia = "INSERT INTO Calificacion (id_inscripcion, nombre_actividad, nota) 
                      VALUES ($id_inscripcion, '$nombre_actividad', $nota)";

        return $this->conexion->query($sentencia);
    }

    // ====================== ELIMINAR ======================

    // Eliminar una calificación
    public function eliminarCalificacion($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("DELETE FROM Calificacion WHERE id_calificacion = '$id'");
    }

    // ====================== MODIFICAR ======================

    // Modificar una calificación
    public function modificarCalificacion($id, $nombre_actividad, $nota)
    {
        $id               = $this->conexion->real_escape_string($id);
        $nombre_actividad = $this->conexion->real_escape_string($nombre_actividad);
        $nota             = (float)$nota;

        $sentencia = "UPDATE Calificacion 
                      SET nombre_actividad = '$nombre_actividad',
                          nota = $nota
                      WHERE id_calificacion = '$id'";

        return $this->conexion->query($sentencia);
    }

    // ====================== CERRAR CONEXIÓN ======================

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
    
    public function existeActividad($id_inscripcion, $actividad) {
    $sql = "SELECT id_calificacion FROM Calificacion 
            WHERE id_inscripcion = ? AND nombre_actividad = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("is", $id_inscripcion, $actividad);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}
/**
 * ⭐ NUEVO MÉTODO - Calcula el promedio de notas de un estudiante
 */
public function obtenerPromedioEstudiante($id_inscripcion) {
    $sql = "SELECT AVG(nota) as promedio FROM Calificacion WHERE id_inscripcion = ?";
    $stmt = $this->conexion->prepare($sql);
    
    if (!$stmt) {
        return 0;
    }
    
    $stmt->bind_param("i", $id_inscripcion);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        $promedio = $fila['promedio'] ?? 0;
        $stmt->close();
        return floatval($promedio);
    }
    
    $stmt->close();
    return 0;
}

/**
 * Inserta 5 notas para un alumno
 */
public function insertarPromedio($id_inscripcion, $promedio) {
    $sql = "INSERT INTO Calificacion (id_inscripcion, nombre_actividad, nota) 
            VALUES ($id_inscripcion, 'Promedio Final', $promedio)";
    return $this->conexion->query($sql);
}

public function insertarCalificacionSimple($id_inscripcion) {
    $sql = "INSERT INTO Calificacion (id_inscripcion, nombre_actividad, nota) 
            VALUES (?, 'Nota automática', 10)";

    $stmt = $this->conexion->prepare($sql);

    if (!$stmt) {
        die("Error en prepare: " . $this->conexion->error);
    }

    $stmt->bind_param("i", $id_inscripcion);

    if ($stmt->execute()) {
        return true;
    } else {
        echo "Error al insertar: " . $stmt->error;
        return false;
    }
}
}
?>