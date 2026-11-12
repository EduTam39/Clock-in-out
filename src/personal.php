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
            <header class="header text-center mb-3 --bs-primary" style="background-color: #135800;">
                <img src="registoads_logo.png" alt="registoad" width="100" height="93" align="center" background>
            </header>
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
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['empleado'], ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td><input class='form-control' 'form-control-sm width-100' type='datetime-local' name='hora_entrada' value='" 
                                        . htmlspecialchars($row['horaEntrada']->format('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') . "'></td>";
                                    echo "<td><input class='form-control' 'form-control-sm width-100' type='datetime-local' name='hora_salida' value='" 
                                        . htmlspecialchars($row['horaSalida']->format('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') . "'></td>";
                                    echo "<td>";
                                    echo "<form method='post' action='actualizar_jornada.php'>";
                                    echo "<input type='hidden' name='id' value='" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "'>";
                                    echo "<button type='submit' class='btn btn-secondary btn-sm w-100'>Actualizar</button>"; 
                                    echo "</td>";
                                    echo "</form>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6'>Error al obtener el historial.</td></tr>";
                            }
                        ?>
                    </tbody>
                </table><br>
                <script>
                const forms = document.querySelectorAll('form');
                forms.forEach(form => {
                    form.addEventListener('submit', function(event) {
                        event.preventDefault();
                        const formData = new FormData(form);
                        const id = formData.get('id');
                        const horaEntrada = form.querySelector('input[name="hora_entrada"]').value;
                        const horaSalida = form.querySelector('input[name="hora_salida"]').value;

                        fetch('actualizar_jornada.php', {
                            method: 'POST',
                            body: new URLSearchParams({
                                id: id,
                                hora_entrada: horaEntrada,
                                hora_salida: horaSalida
                            })
                        })
                        .then(response => response.text())
                        .then(data => {
                            alert(data);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Ocurrió un error al actualizar la jornada.');
                        });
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
