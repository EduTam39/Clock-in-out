<?php
session_start();
include("conex.php");

function mensaje($mensaje,$error){
    if ($error){
     echo "<div id='mensaje' popover>
        <p>$mensaje</p>
        </div>
        <script>
        const popover = document.getElementById('mensaje');
        popover.showPopover();
        setTimeout(function() {
                window.location.href = 'registro.html';
            }, 6000)
            </script>";
    }else{
        echo "<div id='mensaje' popover>
            <p>$mensaje</p>
          </div>
        <script>
        const popover = document.getElementById('mensaje');
        popover.showPopover();
        setTimeout(function() {
                window.location.href = 'login.html';
            }, 6000)
            </script>";
    }
    
}

$numEmpleado = $_POST["numEmpleado"];
$username = $_POST["user"];
$nombre = $_POST["name"];
$apePaterno = $_POST["ApPaterno"];
$apeMaterno = $_POST["apeMaterno"];
$correo = $_POST["email"];
$puesto = $_POST["puestos"];
$fechaNac = $_POST["fechaNacimiento"];
$contra = $_POST["passwd"];

$params = array($numEmpleado,
        $username,
        $nombre,
        $apePaterno,
        $apeMaterno,
        $fechaNac,
        $correo,
        $puesto,
        $contra);

//Esto debe de cambiarse a el procedimeinto almacenado que cifra las cosas
//Ademas de que se debe de hacer algo para que cuando se ingrese un numero de empleado repetido este te diga eso
//Por todo lo demas ya esta funcional
$query = "INSERT INTO tbUsuarios (numEmpleado,nombreUsuario,nombre,apellidoPaterno,apellidoMaterno,fechaNac,correo,puesto,contra) VALUES (?,?,?,?,?,?,?,?,?)";
$stmt = sqlsrv_query($conectar,$query,$params);


if ($stmt == FALSE){
    $errores= sqlsrv_errors();
    $esDuplicado = FALSE;

    foreach ($errores as $error){
        if ($error['SQLSTATE']=='23000' && ($error['code']== 2627 || $error['code']== 2601)){
            $esDuplicado = TRUE;
            break;
        }
    }

    if($esDuplicado){
        mensaje("Ese numero de empleado ya existe. Por favor comunicate con el encargado.",TRUE);
    }else{
        mensaje("Hubo un error al registrarte, intentalo de nuevo más tarde",TRUE);
        die(print_r(sqlsrv_errors(), true));
    }



}else{
    mensaje("Gracias por registrarte, ya puedes inciar sesion.",FALSE);
}
?>