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

require_once 'conexionGrupo.php';
require_once 'conexionMateria.php';
require_once 'conexionDocente.php';

$grupo   = new conexionGrupo();
$materia = new conexionMateria();
$docente = new conexionDocente();

// 🔥 FECHA INICIO AUTOMÁTICA = HOY
$fecha_hoy = date('Y-m-d');

// ====================== INSERTAR ======================
if (isset($_POST['btnInsertar'])) {
    $num_grupo    = (int) $_POST['num_grupo'];
    $ciclo        = strtoupper(trim($_POST['ciclo']));
    $fecha_inicio = $fecha_hoy; // 🔥 AUTOMÁTICA
    $fecha_fin    = $_POST['fecha_fin'];
    $id_materia   = (int) $_POST['id_materia'];
    $id_docente   = (int) $_POST['id_docente'];

    if (!empty($num_grupo) && !empty($ciclo) && !empty($fecha_fin) && !empty($id_materia) && !empty($id_docente)) {

        // 🔥 VALIDAR FECHA FIN >= FECHA INICIO
        if (strtotime($fecha_fin) < strtotime($fecha_hoy)) {
            echo "<script>alert('❌ La fecha fin debe ser MAYOR o IGUAL a hoy ($fecha_hoy)');</script>";
        } else {
            // 🔎 VALIDAR DUPLICADO
            if ($grupo->existeAsignacion($id_materia, $num_grupo, $ciclo)) {
                echo "<script>alert('❌ Esta materia ya tiene un grupo con ese número y ciclo');</script>";
            } else {
                // ✅ INSERTAR
                $resultado = $grupo->insertarGrupo(
                    $num_grupo, $ciclo, $fecha_inicio, $fecha_fin, $id_materia, $id_docente
                );

                echo $resultado
                    ? "<script>alert('✅ Grupo creado!\\nInicio: $fecha_inicio\\nFin: $fecha_fin');</script>"
                    : "<script>alert('❌ Error al crear el grupo');</script>";
            }
        }
    } else {
        echo "<script>alert('Todos los campos son obligatorios');</script>";
    }
}

// ====================== ELIMINAR ======================
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    if ($grupo->tieneInscripciones($id)) {
        echo "<script>alert('❌ No se puede eliminar: el grupo tiene inscripciones');</script>";
    } else {
        $resultado = $grupo->eliminarGrupo($id);
        echo $resultado
            ? "<script>alert('✅ Grupo eliminado correctamente');</script>"
            : "<script>alert('❌ No se pudo eliminar el grupo');</script>";
    }
}

// ====================== MODIFICAR ======================
if (isset($_POST['btnModificar'])) {
    $id           = (int) $_POST['id_grupo'];
    $num_grupo    = (int) $_POST['num_grupo'];
    $ciclo        = strtoupper(trim($_POST['ciclo']));
    $fecha_inicio = $fecha_hoy; // 🔥 SIEMPRE ACTUALIZAR A HOY
    $fecha_fin    = $_POST['fecha_fin'];
    $id_materia   = (int) $_POST['id_materia'];
    $id_docente   = (int) $_POST['id_docente'];

    if (!empty($num_grupo) && !empty($ciclo) && !empty($fecha_fin) && !empty($id_materia) && !empty($id_docente)) {
        // 🔥 VALIDAR FECHA FIN >= FECHA INICIO
        if (strtotime($fecha_fin) < strtotime($fecha_hoy)) {
            echo "<script>alert('❌ La fecha fin debe ser MAYOR o IGUAL a hoy ($fecha_hoy)');</script>";
        } else {
            if ($grupo->existeAsignacionEditar($id_materia, $num_grupo, $ciclo, $id)) {
                echo "<script>alert('❌ Ya existe ese grupo para esa materia y ciclo');</script>";
            } else {
                $resultado = $grupo->modificarGrupo(
                    $id, $num_grupo, $ciclo, $fecha_inicio, $fecha_fin, $id_materia, $id_docente
                );
                echo $resultado
                    ? "<script>alert('✅ Grupo actualizado correctamente');</script>"
                    : "<script>alert('❌ Error al actualizar el grupo');</script>";
            }
        }
    }
}

// ====================== EDITAR ======================
$editar = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $resultado = $grupo->seleccionarGrupo($id);
    $editar = $resultado->fetch_assoc();
}

// ====================== LISTAS ======================
$resultadoGrupos   = $grupo->obtenerGrupos();
$resultadoMaterias = $materia->obtenerMaterias();
$resultadoDocentes = $docente->obtenerDocentes();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Grupos</title>

    <!-- Anti cache -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <!-- Bootstrap + FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="color.css">
</head>
<body>
<div class="container mt-4">
    <div class="mb-4">
        <a href="menu.php" class="btn btn-secondary btn-lg">
            <i class="fas fa-arrow-left me-2"></i>Volver al Menú Principal
        </a>
    </div>

    <h2 class="mb-4">
        <i class="fas fa-users-class text-primary me-2"></i>Gestión de Grupos
    </h2>

    <div class="card shadow-lg mb-4">
        <div class="card-header bg-primary text-white p-3">
            <h4 class="mb-0">
                <i class="fas fa-plus-circle me-2"></i>
                <?= $editar ? 'Editar Grupo' : 'Nuevo Grupo' ?>
            </h4>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <?php if ($editar): ?>
                    <input type="hidden" name="id_grupo" value="<?= $editar['id_grupo'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <!-- NÚMERO GRUPO -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Número Grupo <span class="text-danger">*</span></label>
                        <input type="number" class="form-control form-control-lg" name="num_grupo" min="1" max="20" required
                               value="<?= $editar ? $editar['num_grupo'] : '' ?>">
                    </div>

                    <!-- CICLO -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Ciclo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg text-uppercase" name="ciclo" 
                               placeholder="Ej: 2024-I" maxlength="10" required
                               value="<?= $editar ? htmlspecialchars($editar['ciclo']) : '' ?>">
                    </div>

                    <!-- 🔥 FECHA INICIO - AUTOMÁTICA (NO EDITABLE) -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-success">
                            <i class="fas fa-calendar-check me-1"></i>Fecha Inicio
                        </label>
                        <input type="date" class="form-control form-control-lg bg-success text-white fw-bold" 
                               value="<?= $fecha_hoy ?>" readonly 
                               id="fechaInicio" name="fecha_inicio">
                        
                    </div>

                    <!-- 🔥 FECHA FIN - EDITABLE CON VALIDACIÓN -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-danger">
                            <i class="fas fa-calendar-times me-1"></i>Fecha Fin <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control form-control-lg border-danger" 
                               name="fecha_fin" id="fechaFin" required
                               value="<?= $editar ? $editar['fecha_fin'] : '' ?>"
                               min="<?= $fecha_hoy ?>">
                    </div>
                </div>

                <div class="row g-3 mt-4">
                    <!-- MATERIA -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Materia <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg" name="id_materia" required>
                            <option value="">📚 Selecciona materia...</option>
                            <?php $resultadoMaterias->data_seek(0);
                            while ($fila = $resultadoMaterias->fetch_assoc()): ?>
                                <option value="<?= $fila['id_materia'] ?>"
                                    <?= ($editar && $editar['id_materia'] == $fila['id_materia']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fila['nombre']) ?> 
                                    <small class="text-muted d-block">(<?= htmlspecialchars($fila['nombre_carrera']) ?>)</small>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- DOCENTE -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Docente <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg" name="id_docente" required>
                            <option value="">👨‍🏫 Selecciona docente...</option>
                            <?php $resultadoDocentes->data_seek(0);
                            while ($fila = $resultadoDocentes->fetch_assoc()): ?>
                                <option value="<?= $fila['id_docente'] ?>"
                                    <?= ($editar && $editar['id_docente'] == $fila['id_docente']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fila['nombre'].' '.$fila['apellido']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <!-- BOTONES -->
                <div class="mt-4 pt-3 border-top">
                    <?php if ($editar): ?>
                        <button type="submit" name="btnModificar" class="btn btn-success btn-lg px-5">
                            <i class="fas fa-save me-2"></i>Actualizar Grupo
                        </button>
                        <a href="implementaGrupo.php" class="btn btn-secondary btn-lg px-5">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="btnInsertar" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-plus-circle me-2"></i>Crear Grupo
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- LISTA DE GRUPOS -->
    <h4 class="mb-3">
        <i class="fas fa-list text-info me-2"></i>Grupos Creados 
        <span class="badge bg-primary"><?= $resultadoGrupos->num_rows ?></span>
    </h4>
    
    <div class="table-responsive shadow">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th><i class="fas fa-hashtag"></i> ID</th>
                    <th><i class="fas fa-tag"></i> Grupo</th>
                    <th>Ciclo</th>
                    <th><i class="fas fa-calendar"></i> Fechas</th>
                    <th><i class="fas fa-book"></i> Materia</th>
                    <th><i class="fas fa-chalkboard-teacher"></i> Docente</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $resultadoGrupos->data_seek(0);
                while ($fila = $resultadoGrupos->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $fila['id_grupo'] ?></strong></td>
                        <td>
                            <span class="badge bg-primary"><?= $fila['num_grupo'] ?></span>
                        </td>
                        <td><strong><?= htmlspecialchars($fila['ciclo']) ?></strong></td>
                        <td>
                            <small class="text-success fw-bold"><?= date('d/m/Y', strtotime($fila['fecha_inicio'])) ?></small><br>
                            <small class="text-danger fw-bold"><?= date('d/m/Y', strtotime($fila['fecha_fin'])) ?></small>
                        </td>
                        <td><?= htmlspecialchars($fila['nombre_materia']) ?></td>
                        <td><?= htmlspecialchars($fila['nombre_docente'].' '.$fila['apellido_docente']) ?></td>
                        <td>
                            <a href="?editar=<?= $fila['id_grupo'] ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="?eliminar=<?= $fila['id_grupo'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar grupo <?= $fila['num_grupo'] ?>-<?= $fila['ciclo'] ?>?')">
                                <i class="fas fa-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// 🔥 VALIDACIÓN FECHA FIN EN TIEMPO REAL
document.addEventListener('DOMContentLoaded', function() {
    const fechaInicio = document.getElementById('fechaInicio')?.value || '<?= $fecha_hoy ?>';
    const fechaFin = document.getElementById('fechaFin');
    
    if (fechaFin) {
        fechaFin.min = fechaInicio;
        fechaFin.addEventListener('change', function() {
            if (this.value < fechaInicio) {
                alert('❌ Fecha fin debe ser MAYOR o IGUAL a: ' + new Date(fechaInicio).toLocaleDateString('es'));
                this.value = fechaInicio;
            }
        });
    }
});

// Anti botón atrás
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
window.addEventListener("pageshow", function(event) {
    if (event.persisted) window.location.reload();
});
</script>

</body>
</html>

<?php
$grupo->cerrarConexion();
$materia->cerrarConexion();
$docente->cerrarConexion();
?>