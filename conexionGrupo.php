<?php

class conexionGrupo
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

    // Obtener todos los grupos con información completa
    public function obtenerGrupos()
    {
        return $this->conexion->query(
            "SELECT g.*, 
                    m.nombre AS nombre_materia, 
                    c.nombre AS nombre_carrera,
                    d.nombre AS nombre_docente, 
                    d.apellido AS apellido_docente
             FROM Grupo g
             INNER JOIN Materia m ON g.id_materia = m.id_materia
             INNER JOIN Carrera c ON m.id_carrera = c.id_carrera
             INNER JOIN Docente d ON g.id_docente = d.id_docente
             ORDER BY g.ciclo DESC, m.nombre ASC, g.num_grupo ASC"
        );
    }

    // Obtener un grupo por ID (para editar)
    public function seleccionarGrupo($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("SELECT * FROM Grupo WHERE id_grupo = '$id'");
    }

    // ====================== INSERTAR ======================

    // Insertar un nuevo grupo
    public function insertarGrupo($num_grupo, $ciclo, $fecha_inicio, $fecha_fin, $id_materia, $id_docente)
    {
        $num_grupo     = (int)$num_grupo;
        $ciclo         = $this->conexion->real_escape_string($ciclo);
        $fecha_inicio  = $this->conexion->real_escape_string($fecha_inicio);
        $fecha_fin     = $this->conexion->real_escape_string($fecha_fin);
        $id_materia    = (int)$id_materia;
        $id_docente    = (int)$id_docente;

        $sentencia = "INSERT INTO Grupo (num_grupo, ciclo, fecha_inicio, fecha_fin, id_materia, id_docente) 
                      VALUES ($num_grupo, '$ciclo', '$fecha_inicio', '$fecha_fin', $id_materia, $id_docente)";

        return $this->conexion->query($sentencia);
    }

    // ====================== ELIMINAR ======================

    // Eliminar un grupo
    public function eliminarGrupo($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("DELETE FROM Grupo WHERE id_grupo = '$id'");
    }

    // ====================== MODIFICAR ======================

    // Modificar un grupo
    public function modificarGrupo($id, $num_grupo, $ciclo, $fecha_inicio, $fecha_fin, $id_materia, $id_docente)
    {
        $id           = $this->conexion->real_escape_string($id);
        $num_grupo    = (int)$num_grupo;
        $ciclo        = $this->conexion->real_escape_string($ciclo);
        $fecha_inicio = $this->conexion->real_escape_string($fecha_inicio);
        $fecha_fin    = $this->conexion->real_escape_string($fecha_fin);
        $id_materia   = (int)$id_materia;
        $id_docente   = (int)$id_docente;

        $sentencia = "UPDATE Grupo 
                      SET num_grupo = $num_grupo,
                          ciclo = '$ciclo',
                          fecha_inicio = '$fecha_inicio',
                          fecha_fin = '$fecha_fin',
                          id_materia = $id_materia,
                          id_docente = $id_docente
                      WHERE id_grupo = '$id'";

        return $this->conexion->query($sentencia);
    }

    // ====================== CERRAR CONEXIÓN ======================

    public function cerrarConexion()
    {
        $this->conexion->close();
    }

    public function existeAsignacion($id_materia, $num_grupo, $ciclo) {
    $sql = "SELECT id_grupo FROM Grupo 
            WHERE id_materia = ? 
            AND num_grupo = ? 
            AND ciclo = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("iis", $id_materia, $num_grupo, $ciclo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}

public function tieneInscripciones($id_grupo) {
    $sql = "SELECT id_inscripcion FROM Inscripcion WHERE id_grupo = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $id_grupo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}

public function existeAsignacionEditar($id_materia, $num_grupo, $ciclo, $id_grupo) {
    $sql = "SELECT id_grupo FROM Grupo 
            WHERE id_materia = ? 
            AND num_grupo = ? 
            AND ciclo = ?
            AND id_grupo != ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("iisi", $id_materia, $num_grupo, $ciclo, $id_grupo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}
}
?>