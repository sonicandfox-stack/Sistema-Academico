<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// === PROTECCIÓN DE LOGIN ===
require_once 'ClaseLogin.php';

$login = new ClaseLogin();

// Asegurar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar login
if (!$login->estaLogueado()) {
    header("Location: login.php");
    exit();
}

// 🔥 DOBLE VALIDACIÓN (anti botón atrás)
if (!isset($_SESSION['id_docente'])) {
    header("Location: login.php");
    exit();
}

// Opcional: rol
$esDirector = $login->esDirector();

require_once 'conexionCarrera.php';
$carrera = new conexionCarrera();


// ====================== PROCESOS ======================

// INSERTAR
if (isset($_POST['btnInsertar'])) {
    $nombre = trim($_POST['nombre']);
    if (!empty($nombre)) {
        $resultado = $carrera->insertarCarrera($nombre);
        echo $resultado 
            ? "<script>alert('Carrera insertada correctamente');</script>"
            : "<script>alert('Error al insertar la carrera');</script>";
    } else {
        echo "<script>alert('El nombre de la carrera es obligatorio');</script>";
    }
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $resultado = $carrera->eliminarCarrera($id);
    echo $resultado
        ? "<script>alert('Carrera eliminada correctamente');</script>"
        : "<script>alert('No se pudo eliminar la carrera. Puede estar en uso.');</script>";
}

// MODIFICAR
if (isset($_POST['btnModificar'])) {
    $id = $_POST['id_carrera'];
    $nombre = trim($_POST['nombre']);

    if (!empty($nombre)) {
        $resultado = $carrera->modificarCarrera($id, $nombre);
        echo $resultado
            ? "<script>alert('Carrera actualizada correctamente');</script>"
            : "<script>alert('Error al actualizar la carrera');</script>";
    }
}

// EDITAR
$editar = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $resultado = $carrera->seleccionarCarrera($id);
    $editar = $resultado->fetch_assoc();
}

// LISTA
$resultado = $carrera->obtenerCarreras();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Carreras</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- TU CSS -->
    <link rel="stylesheet" href="color.css">
    
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
</head>
<body>
    <div class="container mt-4">

        <div class="mb-4">
            <a href="menu.php" class="btn btn-secondary btn-lg">
                ← Volver al Menú Principal
            </a>
        </div>

        <h2 class="mb-4">Gestión de Carreras</h2>

        <!-- FORMULARIO -->
        <div class="card mb-4">
            <div class="card-header">
                <strong><?= $editar ? 'Editar Carrera' : 'Nueva Carrera' ?></strong>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?php if ($editar): ?>
                        <input type="hidden" name="id_carrera" value="<?= $editar['id_carrera'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nombre de la Carrera</label>
                        <input type="text" class="form-control" name="nombre"
                               value="<?= $editar ? htmlspecialchars($editar['nombre']) : '' ?>" required>
                    </div>

                    <?php if ($editar): ?>
                        <button type="submit" name="btnModificar" class="btn btn-success">Guardar Cambios</button>
                        <a href="implementaCarrera.php" class="btn btn-secondary">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="btnInsertar" class="btn btn-primary">Insertar Carrera</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- TABLA -->
        <h4>Lista de Carreras</h4>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre de la Carrera</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila['id_carrera'] ?></td>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td>
                        <a href="implementaCarrera.php?editar=<?= $fila['id_carrera'] ?>" 
                           class="btn btn-sm btn-warning">Editar</a>
                        
                        <a href="implementaCarrera.php?eliminar=<?= $fila['id_carrera'] ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Eliminar esta carrera?')">
                            Eliminar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>

    <!-- 🔥 BLOQUEO BOTÓN ATRÁS -->
    <script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    window.addEventListener("pageshow", function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
    </script>

</body>
</html>

<?php
$carrera->cerrarConexion();
?>