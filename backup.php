<?php
session_start();
require_once("ClaseLogin.php");

$login = new ClaseLogin();

// Solo director
if (!$login->estaLogueado() || !$login->esDirector()) {
    header("Location: login.php");
    exit();
}

// Datos de la base
$host = "localhost";
$usuario = "root";
$password = "Fuego!Pan2025";
$bd = "cca_bd";

// Carpeta de respaldos
$rutaCarpeta = "respaldos/";

if (!file_exists($rutaCarpeta)) {
    mkdir($rutaCarpeta, 0777, true);
}

// Nombre del archivo
$fecha = date("Y-m-d_H-i-s");
$archivo = $rutaCarpeta . "respaldo_" . $fecha . ".sql";

// Comando
$comando = "mysqldump --user=$usuario --password=$password --host=$host $bd > $archivo";

// Ejecutar
system($comando);

// Resultado
if (file_exists($archivo)) {
    $mensaje = "✅ Respaldo creado correctamente";
    $detalle = "Archivo: $archivo";
} else {
    $mensaje = "❌ Error al crear respaldo";
    $detalle = "";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Respaldo Manual</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0d1117, #1f2937);
            color: white;
        }

        .contenedor {
            width: 450px;
            margin: 100px auto;
            background: #111827;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 170, 255, 0.5);
            border: 2px solid #00aaff;
            text-align: center;
        }

        h2 {
            color: #00aaff;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #7dd3fc;
            word-wrap: break-word;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: white;
            text-decoration: none;
            background: #00aaff;
            padding: 10px 20px;
            border-radius: 10px;
            transition: 0.3s;
        }

        a:hover {
            background: #0088cc;
            box-shadow: 0 0 10px #00aaff;
        }
    </style>
</head>
<body>

    <div class="contenedor">
        <h2><?php echo $mensaje; ?></h2>
        <p><?php echo $detalle; ?></p>
        <a href="menu.php">⬅ Volver al menú</a>
    </div>

</body>
</html>