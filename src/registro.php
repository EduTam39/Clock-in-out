<?php
session_start();
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $alertaJs = "<script>alert('$mensaje');</script>";
    unset($_SESSION['mensaje']);
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Registro</title>
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    </head>
    <body>
        <div align="center">
            <img src="registoads_logo.png" alt="registoad" width="100" height="93"> 
            <h1>Registro</h1><br>
            <form action="register.php" method="post" align="center">
                <div class="form-group">
                    <div class="form-group mango">
                        <label for="numEpleado">Numero de empleado:</label>
                        <div class="input-group">
                            <input type="text" id="numEmpleado" name="numEmpleado" placeholder="Usuario" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="username">Nombre de usuario:</label>
                        <div class="input-group">
                            <input type="text" id="username" name="user" placeholder="Nombre de usuario" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="nombre">Nombre:</label>
                        <div class="input-group">
                            <input type="text" id="nombre" name="name" placeholder="Nombre" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="apellidoPaterno">Apellido Paterno:</label>
                        <div class="input-group">
                            <input type="text" id="ApPaterno" name="ApPaterno" placeholder="Apellido Paterno" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="apellidoMaterno">Apellido Materno:</label>
                        <div class="input-group">
                            <input type="text" id="apeMaterno" name="apeMaterno" placeholder="Apellido Materno" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="email">Correo electrónico:</label>
                        <div class="input-group">
                            <input type="email" id="email" name="email" placeholder="Correo@ejemplo.com" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="Puesto">Puesto de Trabajo:</label>
                        <div class="input-group">
                            <select id="puestos" name="puestos" multiple size="3">
                                <option value="TI">Tecnoloias de la Informacion</option>
                                <option value="RH">Recursos Humanos</option>
                                <option value="Finanzas">Finanzas</option>
                                <option vlaue="Marketing">Marketing</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="FechaNacimiento">Fecha de Nacimeinto:</label>
                        <div class="input-group">
                            <input type="date" id="fechaNacimiento" name="fechaNacimiento" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="password">Contraseña:</label>
                        <div class="input-group">
                            <input type="password" id="password" name="passwd" placeholder="Contraseña" required><br><br>
                        </div>
                    </div>
                    <input type="submit" value="Registrarse">
                </div>
                
            </form>
        </div>
    </body>
</html>