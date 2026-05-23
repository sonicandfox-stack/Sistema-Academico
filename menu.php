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
$nombreCompleto = $_SESSION['nombre'] . " " . $_SESSION['apellido'];
$rol = $esDirector ? 'Director' : 'Docente';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Control Académico - CCA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            transition: all 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .menu-icon {
            font-size: 2.8rem;
            margin-bottom: 15px;
        }
        .director-badge {
            background-color: #ffc107;
            color: black;
            font-size: 0.9rem;
            padding: 5px 12px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">

        <div class="text-center mb-5">
            <h1 class="display-4 text-primary">🎓 Sistema CCA</h1>
            <p class="lead">Control Académico - Universidad</p>
            
            <div class="mb-3">
                <span class="badge bg-success fs-5">
                    Bienvenido: <?php echo htmlspecialchars($nombreCompleto); ?>
                </span>
                <span class="director-badge ms-2">
                    <?php echo $rol; ?>
                </span>
            </div>
            <hr>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">

            <div class="col">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="menu-icon">🎓</div>
                        <h5 class="card-title">Estudiantes</h5>
                        <p class="card-text">Gestión de estudiantes</p>
                        <a href="implementaEstudiante.php" class="btn btn-primary btn-lg w-100">Ir a Estudiantes</a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="menu-icon">📖</div>
                        <h5 class="card-title">Materias</h5>
                        <p class="card-text">Administrar asignaturas</p>
                        <a href="implementaMateria.php" class="btn btn-primary btn-lg w-100">Ir a Materias</a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="menu-icon">👥</div>
                        <h5 class="card-title">Grupos</h5>
                        <p class="card-text">Gestión de grupos y horarios</p>
                        <a href="implementaGrupo.php" class="btn btn-primary btn-lg w-100">Ir a Grupos</a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="menu-icon">📊</div>
                        <h5 class="card-title">Calificaciones</h5>
                        <p class="card-text">Registrar y gestionar notas</p>
                        <a href="implementaCalificacion.php" class="btn btn-primary btn-lg w-100">Ir a Calificaciones</a>
                    </div>
                </div>
            </div>

            <?php if ($esDirector): ?>

                <div class="col">
                    <div class="card h-100 text-center border-warning">
                        <div class="card-body">
                            <div class="menu-icon">📚</div>
                            <h5 class="card-title">Carreras</h5>
                            <a href="implementaCarrera.php" class="btn btn-warning btn-lg w-100">Ir a Carreras</a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 text-center border-warning">
                        <div class="card-body">
                            <div class="menu-icon">👨‍🏫</div>
                            <h5 class="card-title">Docentes</h5>
                            <a href="implementaDocente.php" class="btn btn-warning btn-lg w-100">Ir a Docentes</a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 text-center border-warning">
                        <div class="card-body">
                            <div class="menu-icon">📝</div>
                            <h5 class="card-title">Inscripciones</h5>
                            <a href="implementaInscripcion.php" class="btn btn-warning btn-lg w-100">Ir a Inscripciones</a>
                        </div>
                    </div>
                </div>

                <div class="col">
        <div class="card h-100 text-center border-danger">
            <div class="card-body">
                <div class="menu-icon">💾</div>
                <h5 class="card-title">Respaldos</h5>
                <p class="card-text">Crear copia de seguridad</p>
                <a href="backup.php" class="btn btn-danger btn-lg w-100">Crear Respaldo</a>
            </div>
               </div>
            </div>

            <div class="col">
    <div class="card h-100 text-center border-info">
        <div class="card-body">
            <div class="menu-icon">⏰</div>
            <h5 class="card-title">Programar Respaldo</h5>
            <p class="card-text">Configurar respaldo automático</p>
            <a href="programar_backup.php" class="btn btn-info btn-lg w-100">Programar</a>
        </div>
    </div>
</div>

            <?php endif; ?>
<?php if ($esDirector): ?>

<div class="col">
    <div class="card h-100 text-center border-success">
        <div class="card-body">
            <div class="menu-icon">📘</div>
            <h5 class="card-title">Manual del Director</h5>

            <p class="card-text">
                Guía de uso para directores
            </p>

            <a href="manual_director.php"
               class="btn btn-success btn-lg w-100">

               Ver Manual

            </a>
        </div>
    </div>
</div>

<?php else: ?>

<div class="col">
    <div class="card h-100 text-center border-primary">
        <div class="card-body">
            <div class="menu-icon">📗</div>
            <h5 class="card-title">Manual del Docente</h5>

            <p class="card-text">
                Guía de uso para docentes
            </p>

            <a href="manual_docente.php"
               class="btn btn-primary btn-lg w-100">

               Ver Manual

            </a>
        </div>
    </div>
</div>

<?php endif; ?>

        </div>

        <div class="text-center mt-5">

            <a href="logout.php" class="btn btn-danger btn-lg">Cerrar Sesión</a>
            <p class="text-muted mt-3">Sistema CCA © 2026</p>
        </div>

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