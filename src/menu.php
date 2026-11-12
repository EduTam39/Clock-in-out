<?php
    session_start();
    // si no jala comentar esto
    if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
        echo "<script type='text/javascript'> alert('Acceso denegado, inicie sesión por favor')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='login.php';\", 1);</script>";
        exit();
    }
    $username = isset($_SESSION['logged_user']) ? $_SESSION['logged_user'] : '';
    $rol = isset($_SESSION['puesto']) ? $_SESSION['puesto']: '';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Menu Principal</title>
        <meta charset="utf-8">
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/customcito.css">
        <script src="../js/bootstrap.bundle.min.js"></script>

        <style>
        .body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .btn-personalizado {
            min-height: 60px; 
            font-size: 18px;
            background-color: #4A8C2A;
            border-radius: 5px;
            color: #fff;
            padding: 0.75rem 1rem; 
        }
        .btn-personalizado:hover {
            background-color: #2a5118;
            border-color: #2c5419;
            color: #fff;
        }
        </style>
    </head>
    <body class="body">
        <main class="main-content">
            <header class="header text-center mb-3 --bs-primary" style="background-color: #135800;">
                <img src="registoads_logo.png" alt="registoad" width="100" height="93" align="center" background>
            </header>
            <div class="container align-items-center mb-3 col-lg-4 col-md-6 col-sm-8 col-10">
                <h2>Bienvenido al Sistema de Control de Jornada</h2>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title ">
                            <p>Usuario: <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-secundary btn-personalizado rounded-1" type="button" href="registro.php" onclick="window.location.href='registro.php'">
                                Registrar entrada / salida
                            </button>
                            <button class="btn btn-secundary btn-personalizado rounded-1" type="button" href="historial.php" onclick="window.location.href='historial.php'">
                                Historial de entradas y salidas
                            </button>
                            <?php if ($rol === 'RH') : ?>
                                <button class="btn btn-secundary btn-personalizado rounded-1" type="button" href="usuarios.php" onclick="window.location.href='usuarios.php'">
                                    Gestión de usuarios
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <p><a href="logout.php">Cerrar sesión</a></p>
                </div>
            </div>
        </main>
        <script src="" async defer></script>
    </body>
</html>