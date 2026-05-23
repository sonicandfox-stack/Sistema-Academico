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

require_once 'conexionEstudiante.php';
require_once 'conexionCarrera.php';

$estudiante = new conexionEstudiante();
$carrera    = new conexionCarrera();

// 🔥 OBTENER CARRERA SELECCIONADA PARA MOSTRAR MATERIAS
$id_carrera_seleccionada = isset($_GET['ver_materias']) ? (int)$_GET['ver_materias'] : 0;
$materias_carrera = null;
$nombre_carrera_seleccionada = '';

if ($id_carrera_seleccionada > 0) {
    $materias_carrera = $carrera->obtenerMateriasPorCarrera($id_carrera_seleccionada);
    $nombre_carrera_seleccionada = $carrera->obtenerNombreCarrera($id_carrera_seleccionada);
}

if (isset($_POST['btnInsertar'])) {
    $nombre     = trim($_POST['nombre']);
    $apellido   = trim($_POST['apellido']);
    $telefono   = trim($_POST['telefono']);
    $email      = trim($_POST['email']);
    $direccion  = trim($_POST['direccion']);
    $id_carrera = $_POST['id_carrera'];

    if (!empty($nombre) && !empty($apellido) && !empty($email) && !empty($id_carrera)) {

        // 🔎 Validar email duplicado
        if ($estudiante->buscarPorEmail($email)) {
            echo "<script>alert('❌ Este email ya está registrado');</script>";
        
        
        } else {

            $resultado = $estudiante->insertarEstudiante($nombre, $apellido, $telefono, $email, $direccion, $id_carrera);

            echo $resultado
                ? "<script>alert('✅ Estudiante insertado correctamente'); window.location.reload();</script>"
                : "<script>alert('❌ Error al insertar');</script>";
        }

    } else {
        echo "<script>alert('Nombre, Apellido, Email y Carrera son obligatorios');</script>";
    }
}
// ====================== ELIMINAR (VERSIÓN RÁPIDA) ======================
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    
    if ($estudiante->eliminarEstudiante($id)) {
        // ✅ REDIRIGIR sin recargar listas pesadas
        header("Location: implementaEstudiante.php");
        exit();
    } else {
        // ❌ Error - mostrar mensaje y parar
        die("<script>alert('❌ Error al eliminar estudiante'); history.back();</script>");
    }
}
if (isset($_POST['btnModificar'])) {
    $id         = $_POST['id_estudiante'];
    $nombre     = trim($_POST['nombre']);
    $apellido   = trim($_POST['apellido']);
    $telefono   = trim($_POST['telefono']);
    $email      = trim($_POST['email']);
    $direccion  = trim($_POST['direccion']);
    $id_carrera = $_POST['id_carrera'];

    if (!empty($nombre) && !empty($apellido) && !empty($email) && !empty($id_carrera)) {
        $resultado = $estudiante->modificarEstudiante($id, $nombre, $apellido, $telefono, $email, $direccion, $id_carrera);

        echo $resultado
            ? "<script>alert('✅ Estudiante actualizado correctamente'); window.location.reload();</script>"
            : "<script>alert('❌ Error al actualizar el estudiante');</script>";
    }
}

$editar = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $resultado = $estudiante->seleccionarEstudiante($id);
    $editar = $resultado->fetch_assoc();
}

$resultadoEstudiantes = $estudiante->obtenerEstudiantes();
$resultadoCarreras    = $carrera->obtenerCarreras();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estudiantes</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- TU CSS -->
    <link rel="stylesheet" href="color.css">
    
    <style>
        .materias-panel {
            display: none;
            animation: slideDown 0.4s ease-out;
        }
        .materias-panel.mostrar {
            display: block !important;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .lista-materias {
            max-height: 300px;
            overflow-y: auto;
        }
        .materia-item {
            transition: all 0.2s;
        }
        .materia-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
    </style>
    
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
</head>
<body>
<div class="container mt-4">
    <div class="mb-4">
        <a href="menu.php" class="btn btn-secondary btn-lg">
            <i class="fas fa-arrow-left me-2"></i>Volver al Menú Principal
        </a>
    </div>

    <h2 class="mb-4"><i class="fas fa-users text-primary me-2"></i>Gestión de Estudiantes</h2>

    <!-- FORMULARIO -->
    <div class="card mb-4 shadow-lg">
        <div class="card-header bg-gradient bg-primary text-white">
            <strong>
                <i class="fas fa-user-plus me-2"></i>
                <?= $editar ? 'Editar Estudiante' : 'Nuevo Estudiante' ?>
            </strong>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($editar): ?>
                    <input type="hidden" name="id_estudiante" value="<?= $editar['id_estudiante'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nombre" required
                               value="<?= $editar ? htmlspecialchars($editar['nombre']) : '' ?>"
                               placeholder="Ej: Juan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Apellido <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="apellido" required
                               value="<?= $editar ? htmlspecialchars($editar['apellido']) : '' ?>"
                               placeholder="Ej: Pérez">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" name="telefono"
                               value="<?= $editar ? htmlspecialchars($editar['telefono']) : '' ?>"
                               placeholder="Ej: 300-1234567">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" required
                               value="<?= $editar ? htmlspecialchars($editar['email']) : '' ?>"
                               placeholder="Ej: estudiante@ejemplo.com">
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="direccion"
                           value="<?= $editar ? htmlspecialchars($editar['direccion']) : '' ?>"
                           placeholder="Ej: Calle 123 #45-67">
                </div>

                <!-- 🔥 SELECT CARRERA CON CONTADOR DE MATERIAS -->
                <div class="mt-4">
                    <label class="form-label fw-bold">Carrera <span class="text-danger">*</span></label>
                    <select class="form-select" name="id_carrera" id="selectCarrera" required>
                        <option value="">🔍 Seleccione una carrera...</option>
                        <?php 
                        $resultadoCarreras->data_seek(0);
                        while ($filaCarrera = $resultadoCarreras->fetch_assoc()): 
                            $numMaterias = $carrera->obtenerMateriasPorCarrera($filaCarrera['id_carrera'])->num_rows;
                        ?>
                            <option value="<?= $filaCarrera['id_carrera'] ?>"
                                <?= ($editar && $editar['id_carrera'] == $filaCarrera['id_carrera']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($filaCarrera['nombre']) ?> 
                                <span class="badge bg-info ms-2"><?= $numMaterias ?> materia<?= $numMaterias != 1 ? 's' : '' ?></span>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- 🔥 PANEL DE MATERIAS (APARECE AL SELECCIONAR CARRERA) -->
                <?php if ($id_carrera_seleccionada > 0 && $materias_carrera): ?>
                <div id="panelMaterias" class="card border-primary shadow-sm mt-3 materias-panel mostrar">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-book-open me-2"></i>
                            Materias de: <?= htmlspecialchars($nombre_carrera_seleccionada) ?>
                        </h6>
                        <span class="badge bg-light text-primary"><?= $materias_carrera->num_rows ?> materias</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="lista-materias">
                            <?php if ($materias_carrera->num_rows > 0): ?>
                                <?php while ($materia = $materias_carrera->fetch_assoc()): ?>
                                <div class="materia-item p-3 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-book text-primary me-3 fs-5"></i>
                                        <div>
                                            <strong><?= htmlspecialchars($materia['nombre_materia']) ?></strong>
                                            <br>
                                            <small class="text-muted">ID: <?= $materia['id_materia'] ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-graduation-cap fa-2x mb-2"></i>
                                    <p>No hay materias registradas para esta carrera</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- BOTONES -->
                <div class="mt-4 pt-3 border-top">
                    <?php if ($editar): ?>
                        <button type="submit" name="btnModificar" class="btn btn-success btn-lg px-4">
                            <i class="fas fa-save me-2"></i>Guardar Cambios
                        </button>
                        <a href="implementaEstudiante.php" class="btn btn-secondary btn-lg px-4">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="btnInsertar" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-plus-circle me-2"></i>Insertar Estudiante
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLA DE ESTUDIANTES -->
    <h4 class="mb-3">
        <i class="fas fa-list text-info me-2"></i>Lista de Estudiantes (<?= $resultadoEstudiantes->num_rows ?>)
    </h4>
    
    <div class="table-responsive">
        <table class="table table-hover table-bordered shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th><i class="fas fa-hashtag"></i> ID</th>
                    <th><i class="fas fa-user"></i> Nombre</th>
                    <th><i class="fas fa-envelope"></i> Email</th>
                    <th><i class="fas fa-phone"></i> Teléfono</th>
                    <th><i class="fas fa-university"></i> Carrera</th>
                    <th><i class="fas fa-cogs"></i> Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $resultadoEstudiantes->data_seek(0);
                while ($fila = $resultadoEstudiantes->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?= $fila['id_estudiante'] ?></strong></td>
                        <td>
                            <strong><?= htmlspecialchars($fila['nombre']) ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($fila['apellido']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($fila['email']) ?></td>
                        <td><?= $fila['telefono'] ?: '<span class="text-muted">No registrado</span>' ?></td>
                        <td>
                            <span class="badge bg-primary fs-6"><?= htmlspecialchars($fila['nombre_carrera']) ?></span>
                            <br><small>
                            
                            </small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="implementaEstudiante.php?editar=<?= $fila['id_estudiante'] ?>" 
                                   class="btn btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="implementaEstudiante.php?eliminar=<?= $fila['id_estudiante'] ?>" 
                                   class="btn btn-danger" title="Eliminar"
                                   onclick="return confirm('¿Eliminar a <?= htmlspecialchars($fila['nombre'].' '.$fila['apellido']) ?>?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// 🔥 FUNCIONALIDAD DINÁMICA PARA SELECT CARRERA
document.getElementById('selectCarrera').addEventListener('change', function() {
    const carreraId = this.value;
    const panel = document.getElementById('panelMaterias');
    
    if (carreraId) {
        // Redirigir para mostrar materias
        window.location.href = `?ver_materias=${carreraId}#panelMaterias`;
    } else if (panel) {
        panel.classList.remove('mostrar');
    }
});

// Anti botón atrás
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
$estudiante->cerrarConexion();
$carrera->cerrarConexion();
?>