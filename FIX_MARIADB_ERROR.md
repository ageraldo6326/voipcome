# Solución: Error 500 en Formulario de Contacto - Problema de Autenticación MariaDB

## Problema
El error 500 ocurre porque Laravel no puede conectarse a la base de datos MariaDB. El servidor MariaDB está usando un método de autenticación (`auth_gssapi_client`) que no es compatible con PHP/PDO.

Error en el log:
```
SQLSTATE[HY000] [2054] The server requested authentication method unknown to the client [auth_gssapi_client]
```

## Cambios Realizados (Temporal)
He modificado tu archivo `.env` para usar:
- `SESSION_DRIVER=cookie` (en lugar de `database`)
- `CACHE_STORE=file` (en lugar de `database`)
- `QUEUE_CONNECTION=sync` (en lugar de `database`)

Esto permite que la aplicación funcione sin requerir acceso a la base de datos para sesiones/caché.

## Solución Permanente: Arreglar la Autenticación en MariaDB

### Opción A: Desde MariaDB CLI (Recomendado)
1. Abre MariaDB/MySQL desde la línea de comandos
2. Ejecuta el script SQL proporcionado: `fix_mariadb_auth.sql`

**Pasos:**
```bash
mysql -h 127.0.0.1 -u root -p
# Te pedirá contraseña: 12345

# Luego ejecuta en el prompt mysql>:
source fix_mariadb_auth.sql;
```

### Opción B: Desde HeidiSQL o DBeaver (Visual)
1. Abre HeidiSQL/DBeaver
2. Conecta a tu servidor MariaDB
3. Ve a: Tools → Run SQL script
4. Selecciona `fix_mariadb_auth.sql`

### Opción C: Desde PHP (si todo falla)
Crea un archivo temporal `fix_auth.php` en tu proyecto raíz:

```php
<?php
// TEMPORAL: Ejecutar solo una vez
$conn = mysqli_connect('127.0.0.1', 'root', '12345', 'mysql');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$sql = "ALTER USER 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY '12345'; FLUSH PRIVILEGES;";
if ($conn->multi_query($sql)) {
    echo "Usuario actualizado correctamente";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
```

Ejecuta: `php fix_auth.php` y luego elimina el archivo.

## Próximos Pasos

1. **Ejecuta la solución MariaDB** (elige la opción que te sea más cómoda)
2. **Verifica la conexión:**
   ```bash
   php artisan db
   ```
3. **Restaura la configuración de session/cache** (opcional, una vez todo funcione):
   ```env
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```

## Verificación
Para verificar que todo funciona:
1. Abre el navegador
2. Ve a tu formulario de contacto
3. Completa y envía el formulario
4. Revisa que NO haya error 500

---

**Nota:** Si tienes problemas para encontrar MySQL/MariaDB, usualmente está en:
- Windows: `C:\Program Files\MariaDB\MariaDB Server\bin\mysql.exe`
- O busca "MariaDB Shell" en el menú Inicio
