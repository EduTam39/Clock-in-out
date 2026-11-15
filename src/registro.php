<?php
    session_start();
    if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
        echo "<script type='text/javascript'> alert('Acceso denegado, inicie sesión por favor')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='login.php';\", 1);</script>";
        exit();
    }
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
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Registrar entrada / salida</title>
        <meta charset="utf-8">
        <link rel="icon" type="image/png" href="registoads_logo.png">
    </head>
    <body>
        <p>Fecha: <?php echo htmlspecialchars(fmt($ahora, 'd/m/Y'), ENT_QUOTES, 'UTF-8'); ?>
           Hora: <?php echo htmlspecialchars(fmt($ahora), ENT_QUOTES, 'UTF-8'); ?></p>

        <?php if ($mensaje !== '') : ?>
            <p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <?php if ($estado === 'sin_entrada') : ?>
            <form method="post">
                <input type="hidden" name="accion" value="entrada">
                <button type="submit">Registrar hora de entrada</button>
            </form>

        <?php elseif ($estado === 'sin_salida') : ?>
            <p>Entrada registrada a las <?php echo htmlspecialchars(fmt($hoy['horaEntrada']), ENT_QUOTES, 'UTF-8'); ?></p>
            <form method="post">
                <input type="hidden" name="accion" value="salida">
                <button type="submit">Registrar hora de salida</button>
            </form>

        <?php elseif ($estado === 'completo') : ?>
            <p>Ya registró su entrada y su salida de hoy. No podrá hacer más registros hasta mañana.</p>

        <?php else : ?>
            <p>No fue posible consultar su jornada. Intente nuevamente más tarde.</p>
        <?php endif; ?>

        <p><a href="historial.php">Consultar mis registros</a> | <a href="menu.php">Regresar al menú</a></p>
    </body>
</html>
