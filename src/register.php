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

$query = "INSERT INTO tbUsuarios VALUES (?,?,?,?,?,?,?,?,?)";

try{
    $stmt = sqlsrv_query($conectar,$query,$params);
    if ($stmt !==false){
    echo "<script type='text/javascript'>
        alert('Gracias por registrarse, ya puede iniciar sesion');
    </script>";
    header("Location: 'login.html'");
    }else{
        echo "<script type='text/javascript'>
        alert('Hubo un error al registrarse');
    </script>";
    
    }
}catch(Exception $e){
    echo "$e";
    die(print_r($sqlsrv_errors(), true));
}

?>