<?php
// Inicio de sesión compatible con sp_Login(?,?) y sus columnas anteriores.
session_start();
require_once __DIR__ . '/seguridad_credenciales.php';

function rechazarLogin(): void
{
    $_SESSION['error'] = 'Usuario o contraseña incorrectos, por favor intente nuevamente.';
    header('Location: login.php');
    exit();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: login.php');
    exit();
}
if (!isset($_POST['user'], $_POST['passwd'])
    || !is_string($_POST['user']) || !is_string($_POST['passwd'])) {
    rechazarLogin();
}
$username = trim($_POST['user']);
$contrasena = $_POST['passwd'];
if ($username === '' || strlen($username) > 255 || $contrasena === '' || strlen($contrasena) > 1024) {
    rechazarLogin();
}

require __DIR__ . '/conex.php';

// 1) Buscar si este usuario ya usa contraseñas protegidas.
$consulta = sqlsrv_query(
    $conectar,
    'SELECT usuario, clave_hash, token_cifrado FROM dbo.AuthCredenciales WHERE usuario = ?',
    [$username]
);
if ($consulta === false) {
    error_log('Clock-in-out: no se pudo consultar AuthCredenciales: ' . print_r(sqlsrv_errors(), true));
    http_response_code(503);
    exit('El servicio de autenticación no está disponible.');
}
$credencial = sqlsrv_fetch_array($consulta, SQLSRV_FETCH_ASSOC);
sqlsrv_free_stmt($consulta);

if ($credencial) {
    // 2a) Usuarios nuevos: verificar el hash, NO consultar con password en claro.
    if (!password_verify($contrasena, (string) $credencial['clave_hash'])) {
        rechazarLogin();
    }
    try {
        $llave = obtenerLlaveCredenciales($config);
        $token = descifrarTokenInterno(
            (string) $credencial['token_cifrado'],
            (string) $credencial['usuario'],
            $llave
        );
    } catch (Throwable $e) {
        error_log('Clock-in-out: fallo de descifrado en autenticación: ' . $e->getMessage());
        http_response_code(503);
        exit('El servicio de autenticación no está disponible.');
    }
    $usuarioParaSP = (string) $credencial['usuario'];
    $claveParaSP = $token;
} else {
    // 2b) Usuarios anteriores: compatibilidad TEMPORAL sin cambio en la DB existente.
    // Esas cuentas NO están migradas; requieren un proceso posterior con el DBA.
    if (($config['permitir_login_heredado'] ?? true) !== true) {
        rechazarLogin();
    }
    $usuarioParaSP = $username;
    $claveParaSP = $contrasena;
}

// 3) Mantener el contrato original para todas las páginas restantes.
$stmt = sqlsrv_query($conectar, '{CALL sp_Login(?,?)}', [$usuarioParaSP, $claveParaSP]);
if ($stmt === false) {
    error_log('Clock-in-out: sp_Login falló: ' . print_r(sqlsrv_errors(), true));
    http_response_code(503);
    exit('El servicio de autenticación no está disponible.');
}
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
sqlsrv_free_stmt($stmt);
if (!$row) {
    rechazarLogin();
}

session_regenerate_id(true);
$_SESSION['valid_user'] = true;
$_SESSION['logged_user'] = $usuarioParaSP;
$_SESSION['puesto'] = $row['puesto'];
$_SESSION['numEmpleado'] = $row['numEmpleado'];
unset($_SESSION['error']);
header('Location: menu.php');
exit();
