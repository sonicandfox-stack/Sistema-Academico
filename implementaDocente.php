<?php
// 🔴 EVITAR CACHE (SIEMPRE ARRIBA)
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

// Rol
$esDirector = $login->esDirector();

require_once 'conexionDocente.php';
$docente = new conexionDocente();

// ====================== PROCESOS ======================

// INSERTAR
if (isset($_POST['btnInsertar'])) {
    $nombre   = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $telefono = trim($_POST['telefono']);
    $email    = trim($_POST['email']);

  if (!empty($nombre) && !empty($apellido) && !empty($email)) {

    // 🔎 Verificar si el email ya existe
    $existe = $docente->existeEmail($email);

    if ($existe) {
        echo "<script>alert('❌ Este email ya está registrado');</script>";
    } else {        $resultado = $docente->insertarDocente($nombre, $apellido, $telefono, $email);

        echo $resultado
            ? "<script>alert('Docente insertado correctamente');</script>"
            : "<script>alert('Error al insertar el docente');</script>";
    }
}
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $resultado = $docente->eliminarDocente($id);

    echo $resultado
        ? "<script>alert('Docente eliminado correctamente');</script>"
        : "<script>alert('No se pudo eliminar el docente');</script>";
}

// MODIFICAR
if (isset($_POST['btnModificar'])) {
    $id       = $_POST['id_docente'];
    $nombre   = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $telefono = trim($_POST['telefono']);
    $email    = trim($_POST['email']);

    if (!empty($nombre) && !empty($apellido) && !empty($email)) {
        $resultado = $docente->modificarDocente($id, $nombre, $apellido, $telefono, $email);

        echo $resultado
            ? "<script>alert('Docente actualizado correctamente');</script>"
            : "<script>alert('Error al actualizar el docente');</script>";
    }
}

// EDITAR
$editar = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $resultado = $docente->seleccionarDocente($id);
    $editar = $resultado->fetch_assoc();
}

// LISTA
$resultado = $docente->obtenerDocentes();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Docentes</title>

    <!-- 🔴 ANTI-CACHE -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- TU CSS -->
    <link rel="stylesheet" href="color.css">
</head>
<body>
    <div class="container mt-4">

        <div class="mb-4">
            <a href="menu.php" class="btn btn-secondary btn-lg">
                ← Volver al Menú Principal
            </a>
        </div>

        <h2 class="mb-4">Gestión de Docentes</h2>

        <!-- FORMULARIO -->
        <div class="card mb-4">
            <div class="card-header">
                <strong><?= $editar ? 'Editar Docente' : 'Nuevo Docente' ?></strong>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?php if ($editar): ?>
                        <input type="hidden" name="id_docente" value="<?= $editar['id_docente'] ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre"
                                   value="<?= $editar ? htmlspecialchars($editar['nombre']) : '' ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" class="form-control" name="apellido"
                                   value="<?= $editar ? htmlspecialchars($editar['apellido']) : '' ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono"
                                   value="<?= $editar ? htmlspecialchars($editar['telefono']) : '' ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email"
                                   value="<?= $editar ? htmlspecialchars($editar['email']) : '' ?>" required>
                        </div>
                    </div>

                    <?php if ($editar): ?>
                        <button type="submit" name="btnModificar" class="btn btn-success">Guardar Cambios</button>
                        <a href="implementaDocente.php" class="btn btn-secondary">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="btnInsertar" class="btn btn-primary">Insertar Docente</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- TABLA -->
        <h4>Lista de Docentes</h4>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila['id_docente'] ?></td>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td><?= htmlspecialchars($fila['apellido']) ?></td>
                    <td><?= htmlspecialchars($fila['telefono']) ?></td>
                    <td><?= htmlspecialchars($fila['email']) ?></td>
                    <td>
                        <a href="implementaDocente.php?editar=<?= $fila['id_docente'] ?>" 
                           class="btn btn-sm btn-warning">Editar</a>
                        
                        <a href="implementaDocente.php?eliminar=<?= $fila['id_docente'] ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Eliminar este docente?')">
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
$docente->cerrarConexion();
?>