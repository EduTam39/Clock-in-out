<?php
    include("conex.php");

    session_start();
    $username = $_POST["user"];
    $contra = $_POST["passwd"];

    $params = array($username, $contra);


    $query = "{CALL sp_Login(?,?)}";
    $stmt = sqlsrv_query($conectar, $query, $params);

    if ($stmt !== false){
	$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        if ($row){
            $_SESSION['valid_user'] = true;
            $_SESSION['logged_user'] = $username;
            $_SESSION['puesto'] = $row['puesto'];
            $_SESSION['numEmpleado'] = $row['numEmpleado'];
            header("Location: menu.php");
	    exit();
        } else {
            $_SESSION['error'] = "Usuario o contraseña incorrectos, por favor intente nuevamente.";
            header("Location: login.php");
	    exit();
        }
    } else {
        http_response_code(500);
        $mnj = "Error al establecer la conexión a la base de datos: ";
	echo "$mnj";
        die(print_r(sqlsrv_errors(), true));
    }
?>
