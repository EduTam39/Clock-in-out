<?php
    include("conex.php");

    $username = $_POST["user"];
    $contra = $_POST["passwd"];

    $query = "SELECT * FROM tbUsuarios WHERE nombreUsuario = ? AND contra = ?";
    $params = array($username, $contra);
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $stmt = sqlsrv_query($conectar, $query, $params, $options);

    if ($stmt){
        $num_rows = sqlsrv_num_rows($stmt);
        if ($num_rows > 0){
            session_start();
            $_SESSION['valid_user'] = true;
            $_SESSION['logged_user'] = $username;
            header("Location: menu.php");
        } else {
            session_start();
            $_SESSION['error'] = "Usuario o contraseña incorrectos, por favor intente nuevamente.";
            header("Location: login.php");
        }
    } else {
        http_response_code(500);
        $mnj = "Error al establecer la conexión a la base de datos: ";
        die(print_r(sqlsrv_errors(), true));
        echo "$mnj";
    }
?>