<?php
// Registro de cuentas nuevas con hash de contraseña y token interno cifrado.
// Conserva EXACTAMENTE los 9 parámetros del sp_RegistrarUsuario existente.
require_once __DIR__ . '/seguridad_credenciales.php';

function mensaje(string $texto, bool $error): void
{
    $destino = $error ? 'registro.html' : 'login.php';
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Registro</title></head><body>';
    echo '<p>' . htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><a href="' . $destino . '">Continuar</a></p>';
    echo '<script>setTimeout(function(){ location.href=' . json_encode($destino) . '; },3000);</script>';
    echo '</body></html>';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}

$campos = ['numEmpleado', 'user', 'name', 'ApPaterno', 'apeMaterno', 'email', 'puestos', 'fechaNacimiento', 'passwd'];
foreach ($campos as $campo) {
    if (!isset($_POST[$campo]) || !is_string($_POST[$campo]) || $_POST[$campo] === '') {
        mensaje('Faltan datos para completar el registro.', true);
        exit();
    }
}

$numEmpleado = trim($_POST['numEmpleado']);
$username = trim($_POST['user']);
$nombre = trim($_POST['name']);
$apePaterno = trim($_POST['ApPaterno']);
$apeMaterno = trim($_POST['apeMaterno']);
$correo = trim($_POST['email']);
$puesto = $_POST['puestos'];
$fechaNac = $_POST['fechaNacimiento'];
$contrasena = $_POST['passwd'];

$mensajeClave = validarContrasenaNueva($contrasena);
if ($mensajeClave !== null) {
    mensaje($mensajeClave, true);
    exit();
}
if ($username === '' || strlen($username) > 255 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    mensaje('Revisa tu usuario y tu correo electrónico.', true);
    exit();
}

// La asignación del puesto RH y la propiedad del número de empleado
// deben validarse en SQL / con el equipo. No forman parte de este cambio.
require __DIR__ . '/conex.php';

try {
    $llave = obtenerLlaveCredenciales($config);
    $hash = generarHashContrasena($contrasena);
    // Token aleatorio de 32 caracteres en lugar de la contraseña del usuario.
    // Así el procedimiento almacenado previo NO guarda la contraseña en claro.
    $token = bin2hex(random_bytes(16));
    $tokenCifrado = cifrarTokenInterno($token, $username, $llave);
} catch (Throwable $e) {
    error_log('Clock-in-out: no se pudo preparar el registro seguro: ' . $e->getMessage());
    http_response_code(503);
    mensaje('El registro seguro no está disponible. Contacta al responsable del servidor.', true);
    exit();
}

if (!sqlsrv_begin_transaction($conectar)) {
    error_log('Clock-in-out: error iniciando transacción: ' . print_r(sqlsrv_errors(), true));
    http_response_code(500);
    mensaje('No fue posible completar el registro.', true);
    exit();
}

// Conservamos la firma original de sp_RegistrarUsuario, sin tocar otras páginas.
$params = [
    $numEmpleado, $username, $nombre, $apePaterno, $apeMaterno,
    $fechaNac, $correo, $puesto, $token
];
$stmt = sqlsrv_query($conectar, '{CALL sp_RegistrarUsuario(?,?,?,?,?,?,?,?,?)}', $params);
if ($stmt === false) {
    $errores = sqlsrv_errors() ?: [];
    sqlsrv_rollback($conectar);
    $duplicado = false;
    foreach ($errores as $error) {
        if (($error['SQLSTATE'] ?? '') === '23000'
            && in_array((int) ($error['code'] ?? 0), [2601, 2627], true)) {
            $duplicado = true;
            break;
        }
    }
    if ($duplicado) {
        mensaje('Ese usuario o número de empleado ya existe.', true);
    } else {
        error_log('Clock-in-out: sp_RegistrarUsuario: ' . print_r($errores, true));
        http_response_code(500);
        mensaje('No fue posible completar el registro.', true);
    }
    exit();
}
sqlsrv_free_stmt($stmt);

// Hash y token cifrado quedan guardados aparte; jamás guardamos el password original.
$stmtAuth = sqlsrv_query(
    $conectar,
    'INSERT INTO dbo.AuthCredenciales (usuario, clave_hash, token_cifrado) VALUES (?, ?, ?)',
    [$username, $hash, $tokenCifrado]
);
if ($stmtAuth === false) {
    error_log('Clock-in-out: tabla AuthCredenciales: ' . print_r(sqlsrv_errors(), true));
    sqlsrv_rollback($conectar);
    http_response_code(500);
    mensaje('No fue posible completar el registro. Verifica la configuración con tu equipo.', true);
    exit();
}
sqlsrv_free_stmt($stmtAuth);

if (!sqlsrv_commit($conectar)) {
    error_log('Clock-in-out: error confirmando registro: ' . print_r(sqlsrv_errors(), true));
    sqlsrv_rollback($conectar);
    http_response_code(500);
    mensaje('No fue posible confirmar el registro.', true);
    exit();
}

mensaje('Gracias por registrarte, ya puedes iniciar sesión.', false);
