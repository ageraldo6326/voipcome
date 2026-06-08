-- Script para arreglar el error de autenticación auth_gssapi_client en MariaDB
-- Ejecuta este script en MariaDB/MySQL como administrador

-- Opción 1: Si el usuario root@127.0.0.1 existe
ALTER USER 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY '12345';

-- Opción 2: Si el usuario root@localhost existe
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '12345';

-- Opción 3: Si el usuario root existe en todas las máquinas (%)
ALTER USER 'root'@'%' IDENTIFIED WITH mysql_native_password BY '12345';

-- Actualizar privilegios
FLUSH PRIVILEGES;

-- Verificar los usuarios y sus métodos de autenticación
SELECT USER, HOST, plugin FROM mysql.user WHERE USER='root';
