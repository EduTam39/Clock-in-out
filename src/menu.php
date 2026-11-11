<?php
    session_start();
    //if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
    //    echo "<script type='text/javascript'> alert('Acceso denegado, inicie sesión por favor')</script>";
    //    echo "<script type='text/javascript'>
    //        setTimeout(\"location.href='login.php';\", 1);</script>";
    //    exit();
    //}
    $username = isset($_SESSION['logged_user']) ? $_SESSION['logged_user'] : '';
?>

<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]>      <html class="no-js"> <!--<![endif]-->
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Menu Principal</title>
        <meta content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="">

        <style>
        .body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            background-color: #135800ff;
        }
        .button {
            width: 300px;
            height: 60px;
            font-size: 18px;
            background-color: #4A8C2A;
            border-radius: 5px;
        }
        </style>
    </head>
    <body class="body">
        <main class="main-content">
            <header class="header">
                <img src="registoads_logo.png" alt="registoad" width="100" height="93" align="center">
            </header>
            <div align="center">
                <h2>Bienvenido al Sistema de Control de Jornada</h2>
                <p>Usuario: <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="menu-options">
                    <div class="menu-option">
                        <button class="button" href="registro.php" onclick="window.location.href='registro.php'">Registrar entrada / salida</button><br><br>
                    </div>
                    <div class="menu-option">
                        <button class="button" href="historial.php" onclick="window.location.href='historial.php'">Historial de entradas y salidas</button>
                    </div>
                </div>
                <p><a href="logout.php">Cerrar sesión</a></p>
            </div>
        </main>
        <script src="" async defer></script>
    </body>
</html>