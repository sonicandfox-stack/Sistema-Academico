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

require_once 'conexionMateria.php';
require_once 'conexionCarrera.php';

$materia = new conexionMateria();
$carrera = new conexionCarrera();


if (isset($_POST['btnInsertar'])) {
    $nombre     = trim($_POST['nombre']);
    $id_carrera = $_POST['id_carrera'];

    if (!empty($nombre) && !empty($id_carrera)) {

        // 🔎 1. Validar que la carrera exista
        if (!$carrera->existeCarrera($id_carrera)) {
            echo "<script>alert('❌ La carrera no existe');</script>";

        } else {

            // 🔎 2. Validar duplicado en la misma carrera
            $existe = $materia->existeMateria($nombre, $id_carrera);

            if ($existe) {
                echo "<script>alert('❌ Esta materia ya existe en esa carrera');</script>";
            } else {

                // ✅ 3. Insertar
                $resultado = $materia->insertarMateria($nombre, $id_carrera);

                echo $resultado
                    ? "<script>alert('Materia insertada correctamente');</script>"
                    : "<script>alert('Error al insertar la materia');</script>";
            }
        }

    } else {
        echo "<script>alert('Nombre y Carrera son obligatorios');</script>";
    }
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $resultado = $materia->eliminarMateria($id);

    echo $resultado
        ? "<script>alert('Materia eliminada correctamente');</script>"
        : "<script>alert('No se pudo eliminar la materia');</script>";
}

if (isset($_POST['btnModificar'])) {
    $id         = $_POST['id_materia'];
    $nombre     = trim($_POST['nombre']);
    $id_carrera = $_POST['id_carrera'];

    if (!empty($nombre) && !empty($id_carrera)) {
        $resultado = $materia->modificarMateria($id, $nombre, $id_carrera);

        echo $resultado
            ? "<script>alert('Materia actualizada correctamente');</script>"
            : "<script>alert('Error al actualizar la materia');</script>";
    }
}


$editar = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $resultado = $materia->seleccionarMateria($id);
    $editar = $resultado->fetch_assoc();
}

$resultadoMaterias = $materia->obtenerMaterias();
$resultadoCarreras = $carrera->obtenerCarreras();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Materias</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- TU CSS -->
    <link rel="stylesheet" href="color.css">

    <!-- Anti cache -->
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

    <h2 class="mb-4">Gestión de Materias</h2>

    <div class="card mb-4">
        <div class="card-header">
            <strong><?= $editar ? 'Editar Materia' : 'Nueva Materia' ?></strong>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($editar): ?>
                    <input type="hidden" name="id_materia" value="<?= $editar['id_materia'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label>Nombre de la Materia</label>
                    <input type="text" class="form-control" name="nombre"
                           value="<?= $editar ? htmlspecialchars($editar['nombre']) : '' ?>" required>
                </div>

                <div class="mb-3">
                    <label>Carrera</label>
                    <select class="form-select" name="id_carrera" required>
                        <option value="">Seleccione</option>
                        <?php while ($fila = $resultadoCarreras->fetch_assoc()): ?>
                            <option value="<?= $fila['id_carrera'] ?>"
                                <?= ($editar && $editar['id_carrera'] == $fila['id_carrera']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($fila['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <?php if ($editar): ?>
                    <button type="submit" name="btnModificar" class="btn btn-success">Guardar</button>
                    <a href="implementaMateria.php" class="btn btn-secondary">Cancelar</a>
                <?php else: ?>
                    <button type="submit" name="btnInsertar" class="btn btn-primary">Insertar</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <h4>Lista de Materias</h4>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Carrera</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($fila = $resultadoMaterias->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['id_materia'] ?></td>
                <td><?= htmlspecialchars($fila['nombre']) ?></td>
                <td><?= htmlspecialchars($fila['nombre_carrera']) ?></td>
                <td>
                    <a href="implementaMateria.php?editar=<?= $fila['id_materia'] ?>"
                       class="btn btn-warning btn-sm">Editar</a>

                    <a href="implementaMateria.php?eliminar=<?= $fila['id_materia'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar materia?')">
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
$materia->cerrarConexion();
$carrera->cerrarConexion();
?>