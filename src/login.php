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
        <title>Iniciar sesión · RegistoaDS</title>
        <meta charset="utf-8">
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/customcito.css">
        <link rel="stylesheet" href="../css/rds-login.css">
        <script src="../js/bootstrap.bundle.min.js"></script>
    </head>
    <body class="ui-auth ui-login">
        <main class="main-content">
            <header class="header text-center mb-3 --bs-primary" style="background-color: #135800;">
                <div class="ui-auth-brand"><img src="registoads_logo.png" alt="RegistoaDS" width="100" height="93"><span>Registoa<strong>DS</strong></span></div>
                <div class="ui-auth-message"><span class="ui-eyebrow">TU ESPACIO DE TRABAJO</span><h2>Tu jornada,<br>más sencilla.</h2><p>Un lugar para organizar tus entradas, salidas y consultar tu actividad con claridad.</p></div>
                <div class="ui-auth-foot"><span class="ui-auth-foot-indicator"></span> Control de jornada · Acceso seguro</div>
            </header>
            <div class="container align-items-center mb-3 col-lg-4 col-md-6 col-sm-8 col-10 ui-auth-panel">
                <div class="form-card">
                    <div class="card-header-band">
                        <div class="ui-eyebrow ui-green">BIENVENIDO DE NUEVO</div>
                        <h1>Iniciar sesión</h1>
                        <p class="ui-form-subtitle">Ingresa tus datos para acceder a tu espacio de trabajo.</p>
                    </div>
                    <div class="card-body">
                        <form action="try_login.php" method="post">
                            <div class="form-group">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label" for="username">Usuario:</label>
                                        <input type="text" class="form-control" id="username" name="user" placeholder="Usuario" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label" for="password">Contraseña:</label>
                                        <input type="password" class="form-control" id="password" name="passwd" placeholder="Contraseña" autocomplete="current-password" required>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button class="btn btn-secondary btn-sm" type="button" id="togglePassword">Mostrar</button>
                                        </div>
                                    </div>
                                    <?php if (!empty($error)) { 
                                        echo "<div class=\"error-message\">";
                                            echo "<p>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</p>";
                                        echo "</div>";
                                    } ?>
                                    <div class="col-md-12 text-center mt-3">
                                        <input class="btn btn-primary ui-submit" type="submit" value="Iniciar sesión">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="text-center mt-3">
                        <p>¿Nuevo usuario? <a href="registro.html">Regístrate aquí</a></p>
                    </div>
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
        </main>
    </body>
</html>

<?php
    unset($_SESSION['error']);
?>