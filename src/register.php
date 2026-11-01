<?php
include("conex.php");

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
        $correo,
        $puesto,
        $fechaNac,
        $contra);

$query = "INSERT INTO tbUsuarios (numEmpleado,nombreUsuario,nombre,apellidoPaterno,apellidoMaterno,fechaNac,correo,puesto,contra) VALUES (?,?,?,?,?,?,?,?,?)";
$stmt = sqlsrv_query($conectar,$query,$params);

sesion_start();
if ($stmt !==false){
    $_SESSION['mensaje']="Gracias por registrarte, ya puedes inicar sesion";
    header("Location: login.php");
}else{
    $_SESSION['mensaje']="Ocurrio un error al registrarte, porfavor consultelo con alguien o intente de nuevo";
    header("Location: registro.php");
}

?>