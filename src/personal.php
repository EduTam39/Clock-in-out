<?php
    session_start();
    if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
        echo "<script type='text/javascript'> alert('Acceso denegado, inicie sesión por favor')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='login.php';\", 1);</script>";
        exit();
    }
    $rol = isset($_SESSION['puesto']) ? $_SESSION['puesto']: '';
    if($rol !== 'RH') {
        echo "<script type='text/javascript'> alert('Acceso denegado, usted no tiene permisos para acceder a esta página')</script>";
        echo "<script type='text/javascript'>
            setTimeout(\"location.href='menu.php';\", 1);</script>";
        exit();
    }
    $username = isset($_SESSION['logged_user']) ? $_SESSION['logged_user'] : '';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Administración de registros del personal</title>
        <link rel="icon" type="image/png" href="registoads_logo.png">
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../css/customcito.css">
        <link rel="stylesheet" href="../css/rds-header.css">
        <script src="../js/bootstrap.bundle.min.js"></script>

        <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .button {
            padding: 10px 20px;
            font-size: 12px;
            background-color: #4A8C2A;
            border-radius: 5px;
        }
        table {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
        }
        tr{
            text-align: center;
            width: 20%;
        }
        </style>
    </head>
    <body>
        <main class="main-content">
            <header class="rds-topbar"><div class="rds-topbar-inner"><a class="rds-brand" href="menu.php" aria-label="RegistoaDS"><span class="rds-brand-mark"><img src="registoads_logo.png" width="47" height="45" alt=""></span><span class="rds-brand-name">Registoa<span>DS</span><small>CONTROL DE JORNADA</small></span></a><nav class="rds-nav" aria-label="Navegación principal"><a class="rds-nav-link" href="menu.php">Inicio</a><a class="rds-nav-link" href="registro.php">Mi jornada</a><a class="rds-nav-link" href="historial.php">Historial</a><?php if (isset($_SESSION['puesto']) && $_SESSION['puesto'] === 'RH') : ?><a class="rds-nav-link" href="personal.php" aria-current="page">Personal RH</a><?php endif; ?><a class="rds-nav-logout" href="logout.php">Salir</a></nav></div></header>
            <div class="rounded-3 overflow-hidden border">
                <h2>Administración de registros del personal.</h2>
                <p>Usuario: <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th class="col-1">ID</th>
                            <th class="col-2">N. empleado</th>
                            <th class="col-2">Nombre</th>
                            <th class="col-3">Hora de Entrada</th>
                            <th class="col-3">Hora de Salida</th>
                            <th class="col-1">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            include("conex.php");
                            $query = "{CALL dbo.sp_JornadasEmpleados}";
                            $stmt = sqlsrv_query($conectar, $query);

                            if ($stmt) {
                                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                    $formId = 'update-' . $row['id'];
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['empleado'], ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td><input class='form-control form-control-sm width-100' type='datetime-local' step='1' form='" 
                                        . htmlspecialchars($formId, ENT_QUOTES, 'UTF-8') . "' name='hora_entrada' value='" 
                                        . htmlspecialchars($row['horaEntrada']->format('Y-m-d\TH:i:s'), ENT_QUOTES, 'UTF-8') . "'></td>";
                                    if ($row['horaSalida'] !== NULL) {
                                        echo "<td><input class='form-control form-control-sm width-100' type='datetime-local' step='1' form='" 
                                            . htmlspecialchars($formId, ENT_QUOTES, 'UTF-8') . "' name='hora_salida' value='" 
                                            . htmlspecialchars($row['horaSalida']->format('Y-m-d\TH:i:s'), ENT_QUOTES, 'UTF-8') . "'></td>";
                                    } else {
                                        echo "<td><input class='form-control form-control-sm width-100' type='datetime-local' step='1' form='" 
                                            . htmlspecialchars($formId, ENT_QUOTES, 'UTF-8') . "' name='hora_salida'>"
                                            . "<h6>No se ha registrado salida</h6>" . "</td>";
                                    }
                                    echo "<td>";
                                    echo "<form id='" . htmlspecialchars($formId, ENT_QUOTES, 'UTF-8') . "' method='post' action='actualizar_jornada.php'>";
                                    echo "<input type='hidden' name='id' value='" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "'>";
                                    echo "<button class='btn btn-secondary btn-sm w-100 btn-actualizar' type='submit'>Actualizar</button>"; 
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6'>Error al obtener el historial.</td></tr>";
                            }
                        ?>
                    </tbody>
                </table><br>
                <script>
                const actualizar = document.querySelectorAll('btn-actualizar');
                actualizar.forEach(button => {
                    button.addEventListener('click', function(event) {
                        alert('Registro actualizado correctamente');
                        location.reload(true);
                    });
                });
                </script>
                </div>
                <div class="text-center">
                        <button class="btn btn-primary" href="menu.php" onclick="window.location.href='menu.php'">
                            Regresar al Menú Principal
                        </button><br><br>
                </div>
            </div>
        </main>
        <script src="../js/bootstrap.bundle.min.js" async defer></script>
    </body>
</html>
