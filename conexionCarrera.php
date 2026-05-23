<?php

class conexionCarrera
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
            die("Error de conexión:" . $this->conexion->connect_error);
        }

        // Para que funcione correctamente con acentos y ñ
        $this->conexion->set_charset("utf8mb4");
    }
    
    // Obtener todas las carreras
    public function obtenerCarreras()
    {
        return $this->conexion->query("SELECT * FROM Carrera ORDER BY nombre ASC");
    }

    // 🔥 NUEVO: Obtener materias de una carrera específica
    public function obtenerMateriasPorCarrera($id_carrera) {
        $id_carrera = (int)$id_carrera;
        $sql = "SELECT m.id_materia, m.nombre AS nombre_materia 
                FROM Materia m 
                WHERE m.id_carrera = ? 
                ORDER BY m.nombre ASC";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_carrera);
        $stmt->execute();
        return $stmt->get_result();
    }

    // 🔥 NUEVO: Obtener nombre de carrera por ID
    public function obtenerNombreCarrera($id_carrera) {
        $id_carrera = (int)$id_carrera;
        $sql = "SELECT nombre FROM Carrera WHERE id_carrera = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_carrera);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->num_rows > 0 ? $resultado->fetch_assoc()['nombre'] : 'Carrera no encontrada';
    }

    // Obtener una carrera por ID (para editar)
    public function seleccionarCarrera($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("SELECT * FROM Carrera WHERE id_carrera = '$id'");
    }
    
    // Insertar una nueva carrera
    public function insertarCarrera($nombre)
    {
        $nombre = $this->conexion->real_escape_string($nombre);

        $sentencia = "INSERT INTO Carrera (nombre) 
                      VALUES ('$nombre')";

        return $this->conexion->query($sentencia);
    }
    
    // Eliminar una carrera
    public function eliminarCarrera($id)
    {
        $id = $this->conexion->real_escape_string($id);
        return $this->conexion->query("DELETE FROM Carrera WHERE id_carrera = '$id'");
    }
    
    // Modificar una carrera
    public function modificarCarrera($id, $nombre)
    {
        $id     = $this->conexion->real_escape_string($id);
        $nombre = $this->conexion->real_escape_string($nombre);

        $sentencia = "UPDATE Carrera 
                      SET nombre = '$nombre' 
                      WHERE id_carrera = '$id'";

        return $this->conexion->query($sentencia);
    }
    
    public function cerrarConexion()
    {
        $this->conexion->close();
    }

    public function existeCarrera($id) {
    $sql = "SELECT id_carrera FROM Carrera WHERE id_carrera = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}
// AGREGAR método para total de materias por carrera
public function obtenerTotalMateriasCarrera($id_carrera) {
    $id_carrera = (int)$id_carrera;
    
    // Específicas + Básicas
    $sql = "SELECT 
                (SELECT COUNT(*) FROM Materia WHERE id_carrera = $id_carrera) as especificas,
                (SELECT COUNT(*) FROM Materia WHERE id_carrera = 0 OR id_carrera IS NULL) as basicas";
    
    $result = $this->conexion->query($sql);
    return $result->fetch_assoc();
}
}
?>