<?php
    session_start();
    if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
        echo "<script type='text/javascript'> alert('Acceso denegado, inicie sesión por favor')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='login.php';\", 1);</script>";
        exit();
    }
    $username = isset($_SESSION['logged_user']) ? $_SESSION['logged_user'] : '';
    $numEmpleado = isset($_SESSION['numEmpleado']) ? (int) $_SESSION['numEmpleado'] : 0;

    include("conex.php");

    //  esto nada más es para que de formato a los datetime
    function fmt($v, $formato = 'H:i:s') {
        if ($v === null) return '—';
        if ($v instanceof DateTimeInterface) return $v->format($formato);
        return date($formato, strtotime($v));
    }

    $mensaje = '';

    // esto para el registro de entrada o salida
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = isset($_POST['accion']) ? $_POST['accion'] : '';
        $sp = null;
        $textoOk = '';

        if ($accion === 'entrada') {
            $sp = 'dbo.sp_RegistrarEntrada';
            $textoOk = 'Entrada registrada correctamente';
        } elseif ($accion === 'salida') {
            $sp = 'dbo.sp_RegistrarSalida';
            $textoOk = 'Salida registrada correctamente';
        }

        if ($sp !== null) {
            $stmt = sqlsrv_query($conectar, "{CALL $sp(?)}", array($numEmpleado));
            if ($stmt === false) {
                error_log(print_r(sqlsrv_errors(), true));
                $mensaje = 'No fue posible completar el registro. Intente nuevamente.';
            } else {
                $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
                if ($row && (int) $row['filas'] === 1) {
                    echo "<script type='text/javascript'> alert('$textoOk')</script>";
                    echo "<script type='text/javascript'>
                        setTimeout(\"location.href='menu.php';\", 1);</script>";
                    exit();
                }
                $mensaje = ($accion === 'entrada')
                    ? 'Ya tiene un registro de entrada para el día de hoy.'
                    : 'No fue posible registrar la salida.';
            }
        }
    }

    // el estado del empleado del día
    $estado = 'error';
    $hoy = null;
    $stmt = sqlsrv_query($conectar, "{CALL dbo.sp_EstadoJornadaHoy(?)}", array($numEmpleado));
    if ($stmt !== false) {
        $hoy = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        if (!$hoy)                           { $estado = 'sin_entrada'; }
        elseif ($hoy['horaSalida'] === null) { $estado = 'sin_salida'; }
        else                                 { $estado = 'completo'; }
    } else {
        error_log(print_r(sqlsrv_errors(), true));
    }

    // las fechs y horas
    $ahora = null;
    $r = sqlsrv_query($conectar, "SELECT GETDATE() AS ahora");
    if ($r !== false) {
        $a = sqlsrv_fetch_array($r, SQLSRV_FETCH_ASSOC);
        $ahora = $a ? $a['ahora'] : null;
    }

    // a partir de aquí es lo del formato, para que se vea como el menú, comenté aquí porque no recuerdo como comentar en html y porque si me salgo de php usar // ya no funciona para comentar
?>



<!DOCTYPE html>
<html>
    <head>
        <title>Registrar entrada / salida</title>
        <meta charset="utf-8">
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/customcito.css">
        <link rel="stylesheet" href="../css/rds-header.css">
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
            <header class="rds-topbar"><div class="rds-topbar-inner"><a class="rds-brand" href="menu.php" aria-label="RegistoaDS"><span class="rds-brand-mark"><img src="registoads_logo.png" width="47" height="45" alt=""></span><span class="rds-brand-name">Registoa<span>DS</span><small>CONTROL DE JORNADA</small></span></a><nav class="rds-nav" aria-label="Navegación principal"><a class="rds-nav-link" href="menu.php">Inicio</a><a class="rds-nav-link" href="registro.php" aria-current="page">Mi jornada</a><a class="rds-nav-link" href="historial.php">Historial</a><?php if (isset($_SESSION['puesto']) && $_SESSION['puesto'] === 'RH') : ?><a class="rds-nav-link" href="personal.php">Personal RH</a><?php endif; ?><a class="rds-nav-logout" href="logout.php">Salir</a></nav></div></header>
            <div class="container align-items-center mb-3 col-lg-4 col-md-6 col-sm-8 col-10">
                <h2>Registro de entrada / salida</h2>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">
                            <p>Usuario: <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
                            <p>Fecha: <strong><?php echo htmlspecialchars(fmt($ahora, 'd/m/Y'), ENT_QUOTES, 'UTF-8'); ?></strong>
                               &nbsp; Hora: <strong id="reloj"><?php echo htmlspecialchars(fmt($ahora), ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        </div>

                        <?php if ($mensaje !== '') : ?>
                            <div class="error-message">
                                <p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="d-grid gap-2">
                            <?php if ($estado === 'sin_entrada') : ?>
                                <form method="post" class="d-grid">
                                    <input type="hidden" name="accion" value="entrada">
                                    <button class="btn btn-secundary btn-personalizado rounded-1" type="submit">
                                        Registrar hora de entrada
                                    </button>
                                </form>

                            <?php elseif ($estado === 'sin_salida') : ?>
                                <p>Entrada registrada a las <?php echo htmlspecialchars(fmt($hoy['horaEntrada']), ENT_QUOTES, 'UTF-8'); ?>.</p>
                                <form method="post" class="d-grid">
                                    <input type="hidden" name="accion" value="salida">
                                    <button class="btn btn-secundary btn-personalizado rounded-1" type="submit">
                                        Registrar hora de salida
                                    </button>
                                </form>

                            <?php elseif ($estado === 'completo') : ?>
                                <p>Ya registró su entrada (<?php echo htmlspecialchars(fmt($hoy['horaEntrada']), ENT_QUOTES, 'UTF-8'); ?>)
                                   y su salida (<?php echo htmlspecialchars(fmt($hoy['horaSalida']), ENT_QUOTES, 'UTF-8'); ?>) de hoy.
                                   No podrá hacer más registros hasta mañana.</p>

                            <?php else : ?>
                                <p>No fue posible consultar su jornada. Intente nuevamente más tarde.</p>
                            <?php endif; ?>

                            <button class="btn btn-secundary btn-personalizado rounded-1" type="button" onclick="window.location.href='historial.php'">
                                Consultar mis registros
                            </button>
                            <button class="btn btn-secundary btn-personalizado rounded-1" type="button" onclick="window.location.href='menu.php'">
                                Regresar al Menú Principal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script>
            (function () {
                var el = document.getElementById('reloj');
                var p = el.textContent.split(':').map(Number);
                if (p.length !== 3 || p.some(isNaN)) return;
                var t = new Date(); t.setHours(p[0], p[1], p[2]);
                setInterval(function () {
                    t.setSeconds(t.getSeconds() + 1);
                    el.textContent = t.toTimeString().slice(0, 8);
                }, 1000);
            })();
        </script>
    </body>
</html>
