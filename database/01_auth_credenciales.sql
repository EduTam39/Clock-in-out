-- EJECUTAR UNA SOLA VEZ en la BASE DE DATOS REAL de Clock-in-out.
-- No modifica las tablas actuales ni los procedimientos almacenados existentes.
-- No contiene contraseñas ni claves secretas.
-- Confirmar previamente el nombre de la base que usa C:/Clock-in-out/config.php.

IF OBJECT_ID(N'dbo.AuthCredenciales', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.AuthCredenciales (
        usuario NVARCHAR(255) NOT NULL PRIMARY KEY,
        clave_hash NVARCHAR(255) NOT NULL,
        token_cifrado NVARCHAR(512) NOT NULL,
        creado_en DATETIME2(0) NOT NULL
            CONSTRAINT DF_AuthCredenciales_creado_en DEFAULT SYSUTCDATETIME()
    );
END;
GO

-- Verificación no destructiva:
SELECT name, create_date FROM sys.tables WHERE object_id = OBJECT_ID(N'dbo.AuthCredenciales');
GO
