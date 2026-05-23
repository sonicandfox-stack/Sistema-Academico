<?php
session_start();
require_once("ClaseLogin.php");

$login = new ClaseLogin();

// Solo director
if (!$login->estaLogueado() || !$login->esDirector()) {
    header("Location: login.php");
    exit();
}

// Guardar programación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $frecuencia = $_POST['frecuencia'];
    $hora = $_POST['hora'];

    $contenido = $frecuencia . "|" . $hora;

    file_put_contents("config_backup.txt", $contenido);

    echo "<h3 style='color:#00aaff; text-align:center;'>✅ Respaldo programado correctamente</h3>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Programar Respaldo</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0d1117, #1f2937);
            color: white;
        }

        .contenedor {
            width: 400px;
            margin: 80px auto;
            background: #111827;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 170, 255, 0.5);
            border: 2px solid #00aaff;
        }

        h2 {
            text-align: center;
            color: #00aaff;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #7dd3fc;
        }

        select, input {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: none;
            outline: none;
            background: #1e293b;
            color: white;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #00aaff;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0088cc;
            box-shadow: 0 0 10px #00aaff;
        }

        .volver {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7dd3fc;
            text-decoration: none;
        }

        .volver:hover {
            color: white;
        }
    </style>
</head>
<body>

    <div class="contenedor">
        <h2>⏰ Programar Respaldo Automático</h2>

        <form method="POST">
            <label>Frecuencia:</label>
            <select name="frecuencia" required>
                <option value="diario">Diario</option>
                <option value="semanal">Semanal</option>
                <option value="mensual">Mensual</option>
            </select>

            <label>Hora:</label>
            <input type="time" name="hora" required>

            <button type="submit">Guardar Programación</button>
        </form>

        <a class="volver" href="menu.php">⬅ Volver al menú</a>
    </div>

</body>
</html>