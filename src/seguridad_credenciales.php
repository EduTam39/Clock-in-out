<?php
/**
 * Seguridad de credenciales de Clock-in-out.
 * No contiene secretos; la llave vive SOLO en C:/Clock-in-out/config.php.
 * Requiere PHP >= 8.0 y la extensión OpenSSL.
 */

declare(strict_types=1);

function validarContrasenaNueva(string $contrasena): ?string
{
    if (!preg_match('//u', $contrasena)) {
        return 'La contraseña debe contener texto válido.';
    }
    $cantidad = preg_match_all('/./us', $contrasena);
    if ($cantidad === false || $cantidad < 12) {
        return 'La contraseña debe tener al menos 12 caracteres.';
    }
    // Protege contra el truncamiento silencioso de bcrypt (si Argon2id no está disponible).
    if (strlen($contrasena) > 72) {
        return 'La contraseña no debe superar 72 bytes (los acentos ocupan más de un byte).';
    }
    return null;
}

function generarHashContrasena(string $contrasena): string
{
    $error = validarContrasenaNueva($contrasena);
    if ($error !== null) {
        throw new InvalidArgumentException($error);
    }
    if (defined('PASSWORD_ARGON2ID')) {
        return password_hash($contrasena, PASSWORD_ARGON2ID, [
            'memory_cost' => 19456, // 19 MiB
            'time_cost' => 2,
            'threads' => 1,
        ]);
    }
    return password_hash($contrasena, PASSWORD_BCRYPT, ['cost' => 12]);
}

function obtenerLlaveCredenciales(array $config): string
{
    $valor = $config['credential_key'] ?? '';
    if (!is_string($valor)) {
        throw new RuntimeException('No está configurada la clave de seguridad.');
    }
    $llave = base64_decode($valor, true);
    if ($llave === false || strlen($llave) !== 32) {
        throw new RuntimeException('La clave de seguridad debe ser base64 de 32 bytes.');
    }
    return $llave;
}

function cifrarTokenInterno(string $token, string $usuario, string $llave): string
{
    if (strlen($llave) !== 32) {
        throw new InvalidArgumentException('Longitud de llave incorrecta.');
    }
    $iv = random_bytes(12);
    $etiqueta = '';
    // Usuario como datos adicionales autenticados: el token no se puede intercambiar entre cuentas.
    $cifrado = openssl_encrypt($token, 'aes-256-gcm', $llave, OPENSSL_RAW_DATA, $iv, $etiqueta, $usuario, 16);
    if ($cifrado === false || strlen($etiqueta) !== 16) {
        throw new RuntimeException('No fue posible proteger el token interno.');
    }
    return base64_encode($iv . $etiqueta . $cifrado);
}

function descifrarTokenInterno(string $contenido, string $usuario, string $llave): string
{
    if (strlen($llave) !== 32) {
        throw new RuntimeException('Longitud de llave incorrecta.');
    }
    $datos = base64_decode($contenido, true);
    if ($datos === false || strlen($datos) < 29) {
        throw new RuntimeException('Token interno inválido.');
    }
    $iv = substr($datos, 0, 12);
    $etiqueta = substr($datos, 12, 16);
    $cifrado = substr($datos, 28);
    $token = openssl_decrypt($cifrado, 'aes-256-gcm', $llave, OPENSSL_RAW_DATA, $iv, $etiqueta, $usuario);
    if ($token === false) {
        throw new RuntimeException('No se pudo autenticar el token interno.');
    }
    return $token;
}
