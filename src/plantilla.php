<?php
// PLANTILLA EXPLICATIVA - NO USAR COMO CONFIGURACIÓN REAL.
// En PowerShell generar una clave de 32 bytes aleatorios:
// php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"
// Y ponerla en 
return [
    'host' => 'IP o nombre del servidor SQL',
    'database' => 'Clock_in_out',
    'user' => 'usuario_sql',
    'password' => 'Contrasena de el usuario para SQL Server',
    'credential_key' => 'PEGA_AQUI_BASE64_DE_32_BYTES_ALEATORIOS',
    // true = mantiene temporalmente login de cuentas anteriores
    // false = solo permite login de cuentas creadas con AuthCredenciales.
    'permitir_login_heredado' => true,
];
