<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once 'ClaseLogin.php';
$login = new ClaseLogin();

if (!$login->estaLogueado()) {
    header("Location: login.php");
    exit();
}

require_once 'conexionCalificacion.php';
require_once 'conexionInscripcion.php';

$calificacion = new conexionCalificacion();
$inscripcion  = new conexionInscripcion();


if (isset($_GET['msg']) && $_GET['msg'] == 'eliminado') {
    echo "<script>alert('✅ Eliminado correctamente');</script>";
}

if (isset($_GET['msg']) && $_GET['msg'] == 'registrado') {
    echo "<script>alert('✅ Calificación registrada correctamente');</script>";
}
// PROCESAR REGISTRO
if (isset($_POST['btnInsertar'])) {
    $id_inscripcion = isset($_POST['id_inscripcion']) ? (int)$_POST['id_inscripcion'] : 0;

    if ($id_inscripcion > 0) {

        // Evitar duplicados
        if (!$calificacion->existeActividad($id_inscripcion, 'Nota automática')) {
            $notas = [
               1 => $_POST['nota1'] ?? 0,
               2 => $_POST['nota2'] ?? 0,
               3 => $_POST['nota3'] ?? 0,
               4 => $_POST['nota4'] ?? 0,
               5 => $_POST['nota5'] ?? 0
            ];
            $promedio = array_sum($notas) / 5;
            $resultado = $calificacion->insertarPromedio($id_inscripcion, $promedio);

            if ($resultado) {
                header("Location: " . $_SERVER['PHP_SELF'] . "?msg=registrado");
                exit();
            }

        } else {
            echo "<script>alert('⚠️ Este alumno ya tiene una nota automática');</script>";
        }

    } else {
        echo "<script>alert('❌ Error: ID inválido');</script>";
    }
}

// Eliminar
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $calificacion->eliminarCalificacion($id);

    // Redirigir limpiando la URL (SIN el ?eliminar)
    header("Location: " . $_SERVER['PHP_SELF'] . "?msg=eliminado");
    exit();
}

$resultadoCalificaciones = $calificacion->obtenerCalificaciones();
$resultadoInscripciones = $inscripcion->obtenerInscripciones();
$alumnos_disponibles = [];
while ($fila = $resultadoInscripciones->fetch_assoc()) {
    $promedio = $calificacion->obtenerPromedioEstudiante($fila['id_inscripcion']);
    if (!$calificacion->existeActividad($fila['id_inscripcion'], 'Nota automática')) {
    $alumnos_disponibles[] = $fila;
}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Calificaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="color.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%);
        }
        
        .alumno-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .alumno-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .alumno-seleccionado {
            border: 4px solid #28a745 !important;
            box-shadow: 0 0 20px rgba(40, 167, 69, 0.3) !important;
            transform: scale(1.02);
        }
        .promedio-aprobado { background: var(--success-gradient) !important; color: white; }
        .promedio-reprobado { background: var(--danger-gradient) !important; color: white; }
        .cuadro-notas { background: var(--primary-gradient); }
        .btn-registrar-alumno {
            background: var(--success-gradient);
            border: none;
            font-weight: bold;
            padding: 12px 30px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <!-- HEADER -->
        <div class="text-center mb-5">
            <a href="menu.php" class="btn btn-outline-secondary btn-lg mb-3">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <h1 class="display-4 fw-bold text-primary mb-3">
                <i class="bi bi-stars"></i> Asignar Calificaciones
            </h1>
            <p class="lead text-muted">Selecciona un alumno disponible para registrar su nota</p>
        </div>
<!-- 🔎 BUSCADOR -->
<div class="mb-4">
    <input type="text" id="buscadorAlumno"
           class="form-control form-control-lg"
           placeholder="🔎 Buscar alumno por nombre, materia o grupo...">
</div>
        <!-- ⭐ LISTA DE ALUMNOS DISPONIBLES ⭐ -->
        <div class="row mb-5" id="listaAlumnos">
            <?php if (empty($alumnos_disponibles)): ?>
                <div class="col-12">
                    <div class="alert alert-success text-center p-5">
                        <i class="bi bi-check-circle-fill fs-1 mb-3 d-block text-success"></i>
                        <h3>🎉 ¡Todos los alumnos están actualizados!</h3>
                        <p class="lead">No hay alumnos disponibles para registrar calificaciones.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($alumnos_disponibles as $alumno): 
                    $promedio = $calificacion->obtenerPromedioEstudiante($alumno['id_inscripcion']);
                    $estado = $promedio >= 7 ? 'APROBADO' : 'REPROBADO';
                    $clase_estado = $promedio >= 7 ? 'promedio-aprobado' : 'promedio-reprobado';
                ?>
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="card alumno-card h-100"
     data-id="<?= $alumno['id_inscripcion'] ?>"
     onclick='seleccionarAlumno(<?= json_encode($alumno, JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= $promedio ?>)'>
                        <div class="card-body p-4 text-center">
                            <div class="mb-3">
                                <i class="bi bi-person-circle fs-1 text-primary"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-2">
                                <?= htmlspecialchars($alumno['nombre_estudiante']) ?>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($alumno['apellido_estudiante']) ?></small>
                            </h5>
                            <p class="card-text mb-3">
                                <strong><?= htmlspecialchars($alumno['nombre_materia']) ?></strong><br>
                                <span class="badge bg-secondary">G<?= $alumno['num_grupo'] ?></span>
                                <span class="badge bg-info"><?= $alumno['ciclo'] ?></span>
                            </p>
                            <div class="mb-3">
                        
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- ALUMNO SELECCIONADO -->
        <div id="alumnoSeleccionado" class="card shadow-lg mb-5" style="display: none;">
            <div class="card-body p-5 text-center">
                <form method="POST">
                    <input type="hidden" name="id_inscripcion" id="input_id_inscripcion">
                    <!-- CUADRO DE NOTAS -->
        <div class="card cuadro-notas mb-5">
            <div class="card-header text-white p-4">
                <h3 class="mb-0"><i class="bi bi-calculator"></i> Calculadora de Promedio (5 Notas)</h3>
            </div>
            <div class="card-body p-5">
                <div class="row g-4 justify-content-center">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-white h4 mb-3">Nota <?= $i ?></label>
                        <input type="number" name="nota<?= $i ?>" id="nota<?= $i ?>"
       class="form-control form-control-lg text-center fs-3" 
       min="0" max="10">
                    </div>
                    <?php endfor; ?>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-light btn-lg w-100 py-4 fs-4" onclick="calcularPromedio()">
                            <i class="bi bi-lightning-charge fs-1 d-block mb-2"></i>
                            CALCULAR
                        </button>
                    </div>
                </div>
                <hr class="my-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="text-white mb-4">Resultado:</h4>
                        <div id="resultado" class="p-5 rounded-4 text-center shadow" 
                             style="background: rgba(255,255,255,0.2); min-height: 150px; backdrop-filter: blur(10px);">
                            <div class="h2 text-white-50 mb-4">Ingrese las 5 notas y haga clic en CALCULAR</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-info-circle"></i> Reglas</h5>
                                <div class="mb-3">
                                    <span class="badge promedio-aprobado fs-6 px-3 py-2 me-2 mb-1 d-block">✅ ≥ 7.0</span>
                                    <strong class="text-success">APROBADO</strong>
                                </div>
                                <div>
                                    <span class="badge promedio-reprobado fs-6 px-3 py-2 me-2 mb-1 d-block">❌ &lt; 7.0</span>
                                    <strong class="text-danger">REPROBADO</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                    <i class="bi bi-check-circle-fill fs-1 text-success mb-4 d-block"></i>
                    <h2 class="display-5 fw-bold mb-3" id="nombre_alumno_sel"></h2>
                    <p class="lead mb-4" id="detalles_alumno_sel"></p>
                    <div class="alert alert-success p-4 mb-4">
                       <i class="bi bi-star-fill fs-2 text-warning me-2"></i>
                       <strong>Promedio a registrar: <span id="promedioFinal">0.00</span></strong>
                    </div>
                    <button type="submit" name="btnInsertar" class="btn btn-success btn-lg px-5 py-3 fs-4">
                        <i class="bi bi-check-lg"></i> ¡CONFIRMAR REGISTRO!
                    </button>
                </form>
            </div>
        </div>

        

        <!-- TABLA COMPLETA -->
        <div class="card shadow-lg">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0"><i class="bi bi-table"></i> Estado General</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Estudiante</th>
                                <th>Materia</th>
                                <th>Grupo</th>
                                <th>Promedio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $resultadoCalificaciones->data_seek(0);
                            while ($fila = $resultadoCalificaciones->fetch_assoc()): 
                                $promedio = $calificacion->obtenerPromedioEstudiante($fila['id_inscripcion']);
                                $estado = $promedio >= 7 ? '✅ APROBADO' : '❌ REPROBADO';
                                $clase = $promedio >= 7 ? 'promedio-aprobado' : 'promedio-reprobado';
                            ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($fila['nombre_estudiante'] . ' ' . $fila['apellido_estudiante']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($fila['nombre_materia']) ?></td>
                                <td>G<?= $fila['num_grupo'] ?> - <?= $fila['ciclo'] ?></td>
                                <td><span class="badge <?= $clase ?> fs-5"><?= number_format($promedio, 2) ?></span></td>
                                <td><span class="badge <?= $clase ?> p-3 fs-6"><?= $estado ?></span></td>
                                <td>
                                    <a href="?eliminar=<?= $fila['id_calificacion'] ?>" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function seleccionarAlumno(alumno, promedioActual) {
        // Ocultar lista
        document.getElementById('listaAlumnos').style.display = 'none';
        
        // Mostrar seleccionado
        const seleccionado = document.getElementById('alumnoSeleccionado');
        document.getElementById('nombre_alumno_sel').textContent = `${alumno.nombre_estudiante} ${alumno.apellido_estudiante}`;
        document.getElementById('detalles_alumno_sel').innerHTML = `
            ${alumno.nombre_materia}<br>
            <strong>Grupo ${alumno.num_grupo} - ${alumno.ciclo}</strong><br>
            <small class="text-muted">Promedio actual: ${promedioActual.toFixed(2)}</small>
        `;
        document.getElementById('input_id_inscripcion').value = alumno.id_inscripcion;
        seleccionado.style.display = 'block';
        
        // Scroll
        seleccionado.scrollIntoView({ behavior: 'smooth' });
    }
    
    function calcularPromedio() {
        const notas = Array.from({length: 5}, (_, i) => parseFloat(document.getElementById(`nota${i+1}`).value) || 0);
        const promedio = notas.reduce((a, b) => a + b, 0) / 5;
        
        const estado = promedio >= 7 ? '✅ APROBADO' : '❌ REPROBADO';
        const clase = promedio >= 7 ? 'promedio-aprobado' : 'promedio-reprobado';
        
        document.getElementById('resultado').innerHTML = `
            <div class="text-white">
                <div class="display-2 fw-bold mb-4 animate__animated animate__pulse animate__infinite">${promedio.toFixed(2)}</div>
                <div class="badge ${clase} px-5 py-4 fs-2">${estado}</div>
                <div class="mt-4 h5">${notas.map(n => `<span class="badge bg-light text-dark me-1">${n}</span>`).join('')}</div>
            </div>
        `;
        document.getElementById('promedioFinal').textContent = promedio.toFixed(2);
    }
    </script>

<script>
document.getElementById("buscadorAlumno").addEventListener("keyup", function () {

    let filtro = this.value.toLowerCase();
    let tarjetas = document.querySelectorAll("#listaAlumnos .col-md-6");

    tarjetas.forEach(function (card) {

        let texto = card.textContent.toLowerCase();

        if (texto.includes(filtro)) {
            card.style.display = "";
        } else {
            card.style.display = "none";
        }
    });

});
</script>
</body>
</html>

<?php
$calificacion->cerrarConexion();
$inscripcion->cerrarConexion();
?>