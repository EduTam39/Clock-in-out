# Mi aportación: cifrado y seguridad de credenciales (Clock-in-out)

## Qué agregué y por qué

En el ZIP original, `register.php` enviaba la contraseña directamente a `sp_RegistrarUsuario(?,?,?,?,?,?,?,?,?)`, y `try_login.php` la enviaba a `sp_Login(?,?)`. El SQL de estos procedimientos NO está en el repositorio. Cambiar sin más a `password_hash()` probablemente rompería el inicio de sesión, porque ese hash tiene una sal aleatoria.

La solución preserva ambos procedimientos existentes y todas las variables de sesión usadas por `menu.php`, `historial.php`, `personal.php` y `registro.php`:

- Nuevos registros: PHP genera un hash irreversible Argon2id (o bcrypt si la instalación no tiene Argon2id); este hash se guarda en la nueva tabla `dbo.AuthCredenciales`. **Nunca** se guarda la contraseña real en el procedimiento de registro.
- Para conservar el procedimiento de registro original, PHP genera un token aleatorio de 32 caracteres y envía **ese token** en el parámetro que antes contenía la contraseña. Su base de datos actual guarda el token, no la contraseña del usuario.
- La tabla nueva guarda el token únicamente cifrado con AES-256-GCM, usando una clave almacenada **fuera del repositorio** en `C:/Clock-in-out/config.php`. Así, el token no queda en claro dentro de la tabla nueva.
- Al iniciar sesión, PHP consulta el hash, valida con `password_verify()`, descifra el token y utiliza el procedimiento `sp_Login` original. Se establecen los mismos valores de sesión que antes. Si no existe registro en la tabla nueva y está permitido el modo heredado, se sigue el comportamiento original para cuentas previas.
- Se evita mostrar errores SQL al navegador y se regenera el identificador de sesión después del login.

**Importante: las contraseñas de cuentas anteriores NO se migran solas.** Con `permitir_login_heredado = true`, esas cuentas siguen usando el esquema antiguo (que podría guardar contraseñas en texto claro). Para protegerlas también se necesita el SQL real de los procedimientos y el esquema de usuarios, o implementar un proceso de restablecimiento de contraseñas. No se debe eliminar la compatibilidad heredada hasta migrarlas.

## Archivos de mi aportación

- `src/seguridad_credenciales.php` (nuevo): hashing, validación y cifrado/descifrado AES-GCM.
- `database/00_verificar_compatibilidad.sql` (nuevo): inspección de parámetros SQL, sin modificaciones.
- `database/01_auth_credenciales.sql` (nuevo): tabla SQL Server para hashes y tokens cifrados.
- `src/register.php` (modificado): guarda datos en ambos destinos en una transacción.
- `src/try_login.php` (modificado): verifica hash y conserva `sp_Login` + sesión existente.
- `src/conex.php` (modificado): no muestra credenciales o mensajes internos SQL al usuario.
- `src/logout.php` (modificado): destruye sesión y elimina cookie.
- `src/registro.html` y `src/login.php` (cambios mínimos en campos de contraseña).
- `src/plantilla.php` (modificado): muestra configuración privada con clave de credenciales.
- `.gitignore` (corregido): quita marcadores de conflicto y evita enviar secretos, logs y `.bak`.
- `tests/test_seguridad.php` (nuevo): pruebas locales de hashing, verificación, cifrado e integridad.

## Qué debe hacer mi compañero EN SU LAPTOP (servidor)

1. **Respaldar la base de datos** y conservar copia de los PHP existentes. Los procedimientos almacenados no se modifican en este paquete.
2. Verificar que el PHP del servidor sea **PHP 8.0 o superior**; que estén habilitadas las extensiones `openssl`, `sqlsrv`, `pdo_sqlsrv` (para esta aplicación en particular basta `sqlsrv`); y que `password_hash()` esté disponible. Desde PowerShell:
   ```powershell
   php -v
   php -m
   ```
   Si Argon2id no está disponible, el código usa bcrypt con coste 12. Las nuevas contraseñas están limitadas a 72 bytes para evitar truncamiento de bcrypt.
3. Ejecutar primero `database/00_verificar_compatibilidad.sql` (solo lectura). Revisar el parámetro 9 de `sp_RegistrarUsuario`, el parámetro 2 de `sp_Login` **y** la columna donde se guarda la contraseña: **todos deben permitir al menos 32 caracteres ASCII** para el token interno (`bin2hex(random_bytes(16))`). Si no, hay que ajustar sus longitudes SQL antes del despliegue. Revisar también que la columna `usuario` permita el mismo identificador de la tabla adicional.
4. Abrir SSMS en la laptop del servidor, seleccionar la **misma base de datos** que indica `C:/Clock-in-out/config.php` y ejecutar `database/01_auth_credenciales.sql`. Esto crea `dbo.AuthCredenciales` sin alterar tablas existentes. No ejecutar en otra base. La cuenta SQL que usa PHP debe poder `SELECT` e `INSERT` en `dbo.AuthCredenciales`.
5. En esa laptop generar **una sola clave** privada (PowerShell, con PHP accesible en PATH):
   ```powershell
   php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"
   ```
   Copiar el valor generado solo dentro de `C:/Clock-in-out/config.php` (archivo que ya usa `conex.php`). Mantener sus campos actuales `host`, `database`, `user`, `password` y añadir:
   ```php
   'credential_key' => 'AQUI_LA_CLAVE_BASE64_GENERADA',
   'permitir_login_heredado' => true,
   ```
   La configuración es un archivo PHP que retorna un arreglo. **No subir esta clave ni capturas de ella a GitHub o al chat**. No ponerla en el frontend. Proteger permisos del archivo y guardar una copia segura fuera de la laptop: perderla hace imposible descifrar los tokens de las cuentas nuevas, que deberán restablecer su acceso.
6. Instalar los archivos PHP modificados en el servidor que ejecuta Apache/IIS/PHP. Hacerlo **junto con la tabla y la clave**; subir solo a GitHub no actualiza mágicamente el sitio de la laptop. Si el servidor sirve los archivos desde otro directorio, copiar a ese directorio (conservar la ubicación del config externo).
7. Ejecutar las pruebas locales: desde la raíz del proyecto `php tests/test_seguridad.php`. Estas pruebas **no requieren** SQL Server ni contienen contraseñas reales.
8. Crear una cuenta NUEVA de prueba con puesto `TI` y contraseña de 12 a 72 bytes, iniciar sesión, visitar `menu.php`, registrar una entrada y ver `historial.php`. Salir e intentar con contraseña equivocada. Confirmar que no se expone la contraseña en SQL.
9. Revisar en SSMS, sin consultar/compartir contraseñas reales:
   ```sql
   SELECT usuario, LEFT(clave_hash, 12) AS prefijo_hash,
          LEN(token_cifrado) AS tamano_token_cifrado
   FROM dbo.AuthCredenciales;
   ```
   El prefijo debe iniciar con `$argon2id$` o `$2y$` y el token cifrado debe ser distinto del token interno usado por el SP. El token de 32 caracteres se guardará en la **tabla original** en lugar del password del usuario. Solo el servidor conoce la llave que lo descifra.
10. Comprobar con un usuario previo que su login sigue funcionando mientras `permitir_login_heredado = true`. Si los SP originales tienen manejo especial de transacciones, devolver estados distintos a errores SQL o límites de contraseña inusuales, coordinar el ajuste con el dueño de la base de datos antes de habilitar registros nuevos.

### Tailscale y dónde se ejecuta el código

Tailscale permite acceder a la máquina del compañero por su IP/nombre de red privada. **El PHP y la clave se ejecutan en la laptop que hospeda el sitio**, no en tu PC al visitar la URL. Los archivos `config.php` y la llave se guardan únicamente en el servidor. Si la laptop está apagada, ni PHP ni SQL estarán disponibles.

## Cómo subir únicamente mi parte a GitHub (sin pisar a mi equipo)

En tu PC instala Git y clona el repositorio con acceso de colaborador:

```powershell
git clone https://github.com/EduTam39/Clock-in-out.git
cd Clock-in-out
git switch -c feature/seguridad-credenciales
```

A continuación, **copia los archivos de esta entrega sobre el clon** conservando la estructura, o usa el archivo `.patch` proporcionado:

```powershell
git apply --check ..\Clock-in-out-seguridad.patch
git apply ..\Clock-in-out-seguridad.patch
git status
git diff --check
git add .gitignore src/conex.php src/register.php src/try_login.php src/logout.php src/registro.html src/login.php src/plantilla.php src/seguridad_credenciales.php database/00_verificar_compatibilidad.sql database/01_auth_credenciales.sql tests/test_seguridad.php GUIA_SEGURIDAD.md
git commit -m "feat: proteger contrasenas y credenciales de acceso"
git push -u origin feature/seguridad-credenciales
```

El comando `git apply` requiere que el clon esté en la versión equivalente al ZIP original; si tu equipo hizo cambios después, es mejor aplicar las modificaciones revisándolas archivo por archivo y resolver cualquier conflicto en la rama. Si el `.patch` no añade esta guía, cópiala aparte y ajusta `git add`.

En GitHub entra a **Pull requests → Compare & pull request**, y pide a tu equipo revisar antes de integrar a `main`. **No subas el ZIP como un archivo dentro del repositorio** ni publiques `C:/Clock-in-out/config.php`.

## Límites y cuestiones pendientes con el equipo

1. **No están los procedimientos SQL originales.** La integración conserva su firma, pero no hay garantía de ejecución hasta ver `sp_RegistrarUsuario` y `sp_Login`, los tipos de sus parámetros y el esquema real.
2. **Usuarios existentes:** login heredado sigue disponible por compatibilidad; sus contraseñas NO quedan protegidas por este cambio. Hay que coordinar una migración/reset al completar el esquema SQL.
3. **El formulario permite autoseleccionar `RH`:** es una vulnerabilidad potencial de permisos que la parte de autenticación no puede corregir sin reglas de negocio y autorización centralizadas; deben revisarla por separado.
4. **CSRF, rate limiting, TLS y auditoría:** no son parte de este cambio mínimo. Para producción real se necesitan controles adicionales. Tailscale restringe el acceso por la red privada autorizada, pero no reemplaza la validación en PHP ni la autorización por roles.
5. **Requisitos SQL:** permisos SELECT/INSERT en la nueva tabla. La transacción de registro supone que el SP original admite la transacción externa y que reporta errores mediante SQL; comprobarlo en el servidor.
6. **Diseño a largo plazo:** cuando se tenga acceso a la definición de `sp_Login` y la tabla de usuarios, conviene integrar el hash directamente en la tabla oficial y eliminar el token interno. Este paquete es un puente compatible para el código entregado, no una sustitución del rediseño completo de autenticación.
