<?php

require_once 'ClaseLogin.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $login = new ClaseLogin();

    if ($login->login($email, $password)) {
        header("Location: menu.php");
        exit();
    } else {
        $mensaje = "Email o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - CCA</title>
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- TU CSS -->
    <link rel="stylesheet" href="color.css">    <style>
        body {
            background-color: #f0f2f5;
        }
        .login-container {
            max-width: 420px;
            margin: 120px auto;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4>🎓 Sistema CCA</h4>
                <p class="mb-0">Iniciar Sesión</p>
            </div>
            <div class="card-body p-4">
                
                <?php if ($mensaje): ?>
                    <div class="alert alert-danger text-center">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               required 
                               autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" 
                               name="password" 
                               class="form-control" 
                               required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        Iniciar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>