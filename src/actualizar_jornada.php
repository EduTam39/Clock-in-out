<?php
    session_start();
    if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
        echo "<script type='text/javascript'> alert('Acceso denegado, inicie sesión por favor')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='login.php';\", 1);</script>";
        exit();
    }
    $rol = isset($_SESSION['puesto']) ? $_SESSION['puesto']: '';
    if($rol !== 'RH') {
        echo "<script type='text/javascript'> alert('Acceso denegado, usted no tiene permisos para acceder a esta página')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='menu.php';\", 1);</script>";
        exit();
    }

    include("conex.php");
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $hora_entrada = isset($_POST['hora_entrada']) ? $_POST['hora_entrada'] : '';
    $hora_salida = isset($_POST['hora_salida']) ? $_POST['hora_salida'] : '';

    $params = array($id, $hora_entrada, $hora_salida);
    $query = "{CALL dbo.sp_ActualizarRegistro(?,?,?)}";
    $stmt = sqlsrv_query($conectar, $query, $params);

    if($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {
        echo "<script type='text/javascript'> alert('Registro actualizado correctamente')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='personal.php';\", 1);</script>";
    }
    exit();
    
?>