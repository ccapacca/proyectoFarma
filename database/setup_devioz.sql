-- =====================================================
-- DEVIOZ - Script de creación de base de datos
-- Ejecutar en phpMyAdmin o MySQL Workbench
-- =====================================================

CREATE DATABASE IF NOT EXISTS devioz_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE devioz_db;

-- Si tu usuario root tiene contraseña en XAMPP, ejecuta:
-- ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'tu_password';
-- FLUSH PRIVILEGES;

-- O crea un usuario específico para la aplicación:
-- CREATE USER 'devioz_user'@'localhost' IDENTIFIED BY 'DeViozPass2024!';
-- GRANT ALL PRIVILEGES ON devioz_db.* TO 'devioz_user'@'localhost';
-- FLUSH PRIVILEGES;

SELECT 'Base de datos devioz_db creada exitosamente' AS resultado;
