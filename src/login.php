<?php
    session_start();
    if (isset($_SESSION['valid_user']) && $_SESSION['valid_user'] === true) {
        header("Location: menu.php");
        exit();
    }
    $error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Iniciar sesión</title>
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        
        <div align="center">
            <div class="container">
                <img src="registoads_logo.png" alt="registoad" width="100" height="93"> 
                <h1>Iniciar sesión</h1><br>
            </div>
            <div class="auth-form">
                <form action="try_login.php" method="post">
                    <div class="form-group">
                        <div class="form-group mango">
                            <label for="username">Usuario:</label>
                            <div class="input-group">
                                <input type="text" id="username" name="user" placeholder="Usuario" required><br><br>
                            </div>
                        </div>
                        <div class="form-group mango">
                            <label for="password">Contraseña:</label>
                            <button type="button" id="togglePassword">Mostrar</button>
                            <div class="input-group">
                                <input type="password" id="password" name="passwd" placeholder="Contraseña" required><br><br>
                            </div>
                        </div>
                        <?php if (!empty($error)) { ?>
                            <div class="error-message">
                                <p><?php echo $error; } ?>
                                </p>
                            </div>
                        <input type="submit" value="Iniciar sesión">
                    </div>
                </form>
                <p>¿Nuevo usuario? <a href="registro.html">Regístrate aquí</a></p>
                <script>
                    const passwordInput = document.getElementById("password");
                    const toggleButton = document.getElementById("togglePassword");
                    toggleButton.addEventListener('click', function() {
                    const type = passwordInput.getAttribute("type") === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute("type", type);
                    this.textContent = type === "password" ? 'Mostrar' : 'Ocultar';       
                    })
                </script>
            </div>
        </div>
    </body>
</html>

<?php
    unset($_SESSION['error']);
?>