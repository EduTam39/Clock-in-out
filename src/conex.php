<?php
// Conexión central. NO guardar aquí usuarios, contraseñas ni claves de cifrado.
$archivoConfig = 'C:/Clock-in-out/config.php';
if (!is_file($archivoConfig)) {
    error_log('Clock-in-out: falta el archivo privado de configuración.');
    http_response_code(503);
    exit('Servicio temporalmente no disponible.');
}
$config = require $archivoConfig;
if (!is_array($config)) {
    error_log('Clock-in-out: configuración inválida.');
    http_response_code(503);
    exit('Servicio temporalmente no disponible.');
}
$servername = $config['host'] ?? '';
$conectioninfo = [
    'Database' => $config['database'] ?? '',
    'UID' => $config['user'] ?? '',
    'PWD' => $config['password'] ?? '',
    // Se conserva temporalmente la configuración TLS existente de tu equipo.
    // Para producción debe instalarse un certificado SQL Server válido y verificable.
    'TrustServerCertificate' => true,
    'Driver' => '{ODBC Driver 18 for SQL Server}'
];
$conectar = sqlsrv_connect($servername, $conectioninfo);
if ($conectar === false) {
    error_log('Clock-in-out: error SQL Server: ' . print_r(sqlsrv_errors(), true));
    http_response_code(503);
    exit('Servicio temporalmente no disponible.');
}
