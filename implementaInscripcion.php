<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once 'ClaseLogin.php';

$login = new ClaseLogin();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!$login->estaLogueado()) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['id_docente'])) {
    header("Location: login.php");
    exit();
}

$esDirector = $login->esDirector();

require_once 'conexionInscripcion.php';
require_once 'conexionGrupo.php';
require_once 'conexionEstudiante.php';

$inscripcion = new conexionInscripcion();
$grupo       = new conexionGrupo();
$estudiante  = new conexionEstudiante();


if (isset($_POST['btnInsertar'])) {
    $id_grupo      = $_POST['id_grupo'];
    $id_estudiante = $_POST['id_estudiante'];

    if (!empty($id_grupo) && !empty($id_estudiante)) {

        // 🔎 VALIDAR SI YA EXISTE
        if ($inscripcion->existeInscripcion($id_grupo, $id_estudiante)) {

            echo "<script>alert('❌ Este estudiante ya está inscrito en ese grupo');</script>";

        } else {

            // ✅ INSERTAR
            $resultado = $inscripcion->insertarInscripcion($id_grupo, $id_estudiante);

            echo $resultado
                ? "<script>alert('Inscripción realizada correctamente');</script>"
                : "<script>alert('Error al inscribir');</script>";
        }

    } else {
        echo "<script>alert('Debe seleccionar un Grupo y un Estudiante');</script>";
    }
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $resultado = $inscripcion->eliminarInscripcion($id);

    echo $resultado
        ? "<script>alert('Inscripción eliminada correctamente');</script>"
        : "<script>alert('No se pudo eliminar la inscripción');</script>";
}

$resultadoInscripciones = $inscripcion->obtenerInscripciones();
$resultadoGrupos        = $grupo->obtenerGrupos();
$resultadoEstudiantes   = $estudiante->obtenerEstudiantes();
?>

<!DOCTYPE html>
<html lang="es">
<head>
     
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inscripciones</title>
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

    <h2 class="mb-4">Gestión de Inscripciones a Grupos</h2>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Nueva Inscripción</strong>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Estudiante</label>
                        <select class="form-select" name="id_estudiante" required>
                            <option value="">Seleccione</option>
                            <?php while ($fila = $resultadoEstudiantes->fetch_assoc()): ?>
                                <option value="<?= $fila['id_estudiante'] ?>">
                                    <?= htmlspecialchars($fila['nombre'].' '.$fila['apellido']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Grupo</label>
                        <select class="form-select" name="id_grupo" required>
                            <option value="">Seleccione</option>
                            <?php while ($fila = $resultadoGrupos->fetch_assoc()): ?>
                                <option value="<?= $fila['id_grupo'] ?>">
                                    <?= htmlspecialchars($fila['nombre_materia']) ?> - 
                                    Grupo <?= $fila['num_grupo'] ?> (<?= htmlspecialchars($fila['ciclo']) ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                </div>

                <button type="submit" name="btnInsertar" class="btn btn-primary">
                    Realizar Inscripción
                </button>
            </form>
        </div>
    </div>

    <h4>Lista de Inscripciones</h4>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Estudiante</th>
            <th>Materia</th>
            <th>Grupo</th>
            <th>Ciclo</th>
            <th>Docente</th>
            <th>Acción</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($fila = $resultadoInscripciones->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['id_inscripcion'] ?></td>
                <td><?= $fila['fecha_inscripcion'] ?></td>
                <td><?= htmlspecialchars($fila['nombre_estudiante'].' '.$fila['apellido_estudiante']) ?></td>
                <td><?= htmlspecialchars($fila['nombre_materia']) ?></td>
                <td>Grupo <?= $fila['num_grupo'] ?></td>
                <td><?= htmlspecialchars($fila['ciclo']) ?></td>
                <td><?= htmlspecialchars($fila['nombre_docente'].' '.$fila['apellido_docente']) ?></td>
                <td>
                    <a href="implementaInscripcion.php?eliminar=<?= $fila['id_inscripcion'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar inscripción?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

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
$inscripcion->cerrarConexion();
$grupo->cerrarConexion();
$estudiante->cerrarConexion();
?>