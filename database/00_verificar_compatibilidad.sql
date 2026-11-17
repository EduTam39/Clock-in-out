-- CONSULTA DE SOLO LECTURA. Ejecutar en la misma DB que usa PHP.
-- Ayuda a comprobar si las firmas de los SP pueden aceptar el token de 32 caracteres.
SELECT
    SCHEMA_NAME(o.schema_id) AS esquema,
    o.name AS procedimiento,
    p.parameter_id AS orden_parametro,
    p.name AS parametro,
    TYPE_NAME(p.user_type_id) AS tipo,
    CASE
        WHEN TYPE_NAME(p.user_type_id) IN ('nchar', 'nvarchar') AND p.max_length > 0
            THEN p.max_length / 2
        WHEN p.max_length = -1 THEN -1
        ELSE p.max_length
    END AS longitud_aproximada_caracteres,
    p.max_length AS longitud_en_bytes
FROM sys.objects AS o
INNER JOIN sys.parameters AS p ON p.object_id = o.object_id
WHERE o.type IN ('P', 'PC')
  AND o.name IN ('sp_RegistrarUsuario', 'sp_Login')
ORDER BY o.name, p.parameter_id;

-- Revisar especialmente:
-- sp_RegistrarUsuario parámetro 9: >= 32 caracteres.
-- sp_Login parámetro 2: >= 32 caracteres.
-- Además, el campo que guarda la contraseña/token en la tabla existente debe tener >= 32 caracteres.
-- El nombre y el campo de esa tabla no vienen en el ZIP; confirmar con quien administra SQL Server.
