<?php
// PLANTILLA EXPLICATIVA - NO USAR COMO CONFIGURACIÓN REAL.
// El archivo auténtico va en C:/Clock-in-out/config.php y NO se sube a GitHub.
// En PowerShell generar una clave de 32 bytes aleatorios:
// php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"
return [
    'host' => 'IP o nombre del servidor SQL',
    'database' => 'Clock_in_out',
    'user' => 'usuario_sql',
    'password' => 'CONTRASENA_SQL_REAL_SOLO_EN_CONFIG_LOCAL',
    'credential_key' => 'PEGA_AQUI_BASE64_DE_32_BYTES_ALEATORIOS',
    // true = mantiene temporalmente login de cuentas anteriores (NO protege esas contraseñas).
    // false = solo permite login de cuentas creadas con AuthCredenciales.
    'permitir_login_heredado' => true,
];
