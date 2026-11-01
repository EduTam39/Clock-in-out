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
        <title>Iniciar sesión</title>
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
    </head>
    <body>
        
        <div align="center">
            <div class="container">
                <img src="registoads_logo.png" alt="registoad" width="100" height="93"> 
                <h1>Iniciar sesión</h1><br>
            </div>
            <form action="auth.php" method="post">
                <div class="form-group">
                    <div class="form-group mango">
                        <label for="username">Usuario:</label>
                        <div class="input-group">
                            <input type="text" id="username" name="user" placeholder="Usuario" required><br><br>
                        </div>
                    </div>
                    <div class="form-group mango">
                        <label for="password">Contraseña:</label>
                        <div class="input-group">
                            <input type="password" id="password" name="passwd" placeholder="Contraseña" required><br><br>
                        </div>
                    </div>
                    <input type="submit" value="Iniciar sesión">
                </div>
            </form>
            <p>¿Nuevo usuario? <a href="registro.html">Regístrate aquí</a></p>
        </div>
    </body>
</html>

