<?php
    session_start();
    if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
        echo "<script type='text/javascript'> alert('Acceso denegado, inicie sesión por favor')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='login.php';\", 1);</script>";
        exit();
    }
    $username = isset($_SESSION['logged_user']) ? $_SESSION['logged_user'] : '';
    $numEmpleado = isset($_SESSION['numEmpleado']) ? $_SESSION['numEmpleado'] : '';
?>

<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]>      <html class="no-js"> <!--<![endif]-->
<html>
    <head>
        <title>Historial de Entradas y Salidas</title>
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../css/customcito.css">
        <link rel="stylesheet" href="../css/rds-header.css">
        <script src="../js/bootstrap.bundle.min.js"></script>

        <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .button {
            padding: 10px 20px;
            font-size: 12px;
            background-color: #4A8C2A;
            border-radius: 5px;
        }
        table {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
        }
        tr{
            text-align: center;
            width: 20%;
        }
        </style>
    </head>
    <body>
        <main class="main-content">
            <header class="rds-topbar"><div class="rds-topbar-inner"><a class="rds-brand" href="menu.php" aria-label="RegistoaDS"><span class="rds-brand-mark"><img src="registoads_logo.png" width="47" height="45" alt=""></span><span class="rds-brand-name">Registoa<span>DS</span><small>CONTROL DE JORNADA</small></span></a><nav class="rds-nav" aria-label="Navegación principal"><a class="rds-nav-link" href="menu.php">Inicio</a><a class="rds-nav-link" href="registro.php">Mi jornada</a><a class="rds-nav-link" href="historial.php" aria-current="page">Historial</a><?php if (isset($_SESSION['puesto']) && $_SESSION['puesto'] === 'RH') : ?><a class="rds-nav-link" href="personal.php">Personal RH</a><?php endif; ?><a class="rds-nav-logout" href="logout.php">Salir</a></nav></div></header>
            <div class="rounded-3 overflow-hidden border">
                <h2>Historial de Entradas y Salidas</h2>
                <p>Usuario: <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="container-fluid px-4 container text-center">
                <table class="table table-bordered mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>Hora de Entrada</th>
                            <th>Hora de Salida</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            include("conex.php");
                            $query = "{CALL sp_HorarioEmpleado(?)}";
                            $params = array($numEmpleado);
                            $stmt = sqlsrv_query($conectar, $query, $params);

                            if ($stmt) {
                                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['horaEntrada']->format('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td>";  
if ($row['horaSalida'] !== NULL){
echo htmlspecialchars($row['horaSalida']->format('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8');
}else{echo "No se ha registrado salida";
}
echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>Error al obtener el historial.</td></tr>";
                            }
                        ?>
                        </tbody>
                </table><br>
                </div>
                <div class="text-center">
                        <button class="btn btn-primary" href="menu.php" onclick="window.location.href='menu.php'">
                            Regresar al Menú Principal
                        </button><br><br>
                </div>
            </div>
        </main>
        <script src="../js/bootstrap.bundle.min.js" async defer></script>
    </body>
</html>
