<?php
// Ejecutar: php tests/test_seguridad.php
// No utiliza SQL Server, no requiere credenciales reales.
require __DIR__ . '/../src/seguridad_credenciales.php';

function comprobar(bool $condicion, string $mensaje): void
{
    if (!$condicion) {
        fwrite(STDERR, "FALLO: $mensaje\n");
        exit(1);
    }
    echo "OK: $mensaje\n";
}

$clave = base64_encode(random_bytes(32));
$llave = obtenerLlaveCredenciales(['credential_key' => $clave]);
comprobar(strlen($llave) === 32, 'clave de seguridad de 32 bytes');
try {
    obtenerLlaveCredenciales(['credential_key' => '1234']);
    comprobar(false, 'rechazar clave inválida');
} catch (RuntimeException $e) {
    comprobar(true, 'rechazar clave inválida');
}

$password = 'Contraseña Larga 2026!';
comprobar(validarContrasenaNueva($password) === null, 'contraseña aceptada');
comprobar(validarContrasenaNueva('1234567') !== null, 'contraseña corta rechazada');
comprobar(validarContrasenaNueva(str_repeat('x', 73)) !== null, 'más de 72 bytes rechazados');
$hash1 = generarHashContrasena($password);
$hash2 = generarHashContrasena($password);
comprobar($hash1 !== $hash2, 'salt aleatorio por hash');
comprobar(password_verify($password, $hash1), 'contraseña correcta');
comprobar(!password_verify('contraseña incorrecta', $hash1), 'contraseña incorrecta rechazada');
comprobar(strlen($hash1) <= 255, 'hash cabe en NVARCHAR(255)');

$token = bin2hex(random_bytes(16));
$encriptado = cifrarTokenInterno($token, 'usuario_prueba', $llave);
comprobar($token !== $encriptado, 'token interno no está en claro');
comprobar(descifrarTokenInterno($encriptado, 'usuario_prueba', $llave) === $token, 'descifrado para usuario correcto');
try {
    descifrarTokenInterno($encriptado, 'otro_usuario', $llave);
    comprobar(false, 'impedir intercambio de tokens entre cuentas');
} catch (RuntimeException $e) {
    comprobar(true, 'impedir intercambio de tokens entre cuentas');
}
$datos = base64_decode($encriptado, true);
$datos[29] = chr(ord($datos[29]) ^ 1);
try {
    descifrarTokenInterno(base64_encode($datos), 'usuario_prueba', $llave);
    comprobar(false, 'impedir token alterado');
} catch (RuntimeException $e) {
    comprobar(true, 'impedir token alterado');
}
echo "\nTodas las pruebas locales de seguridad pasaron.\n";
