<?php
session_start();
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
        $fechaNac,
        $correo,
        $puesto,
        $contra);

$query = "INSERT INTO tbUsuarios (numEmpleado,nombreUsuario,nombre,apellidoPaterno,apellidoMaterno,fechaNac,correo,puesto,contra) VALUES (?,?,?,?,?,?,?,?,?)";
$stmt = sqlsrv_query($conectar,$query,$params);

if ($stmt == FALSE){
    die(print_r(sqlsrv_errors(), true));
}else{
    echo "<div id='mensaje' popover>
            <p>Gracias por registrarte, ya puedes inicar sesion</p>
          </div>
    <script>
    const popover = document.getElementById('mensaje');
    popover.showPopover();
    setTimeout(esperar() {
        window.location.href = 'login.php';
    }, 3500);
    </script>";
}
?>