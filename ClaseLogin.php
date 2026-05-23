<?php
// ClaseLogin.php

class ClaseLogin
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

    public function login($email, $password)
    {
        $email = $this->conexion->real_escape_string($email);
        $password = $this->conexion->real_escape_string($password);

        $sql = "SELECT id_docente, nombre, apellido, email 
                FROM Docente 
                WHERE email = '$email' AND password = '$password'";

        $resultado = $this->conexion->query($sql);

        if ($resultado && $resultado->num_rows === 1) {
            $docente = $resultado->fetch_assoc();

            session_start();
            $_SESSION['id_docente'] = $docente['id_docente'];
            $_SESSION['nombre']     = $docente['nombre'];
            $_SESSION['apellido']   = $docente['apellido'];
            $_SESSION['email']      = $docente['email'];

            // Definir rol
            if ($docente['email'] === 'director@uca.edu') {
                $_SESSION['rol'] = 'director';
            } else {
                $_SESSION['rol'] = 'docente';
            }

            return true;
        }
        return false;
    }

    public function estaLogueado()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['id_docente']);
    }

    public function esDirector()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['rol']) && $_SESSION['rol'] === 'director';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
    }

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
}
?>