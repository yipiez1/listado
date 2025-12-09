<?php
/**
 * conectar.php
 * Función para establecer la conexión a la base de datos usando PDO.
 */

function conectar($db_name) {
    // Configuración de la base de datos (ajusta si es necesario)
    $host = 'localhost';
    $user = 'root';
    $pass = ''; // Clave vacía por defecto en la mayoría de instalaciones XAMPP/WAMP
    $dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";
    
    // Opciones de conexión PDO para manejo de errores
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    try {
        // Intentar crear la conexión
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        error_log("Error de conexión a la BD: " . $e->getMessage());
        return null; 
    }
}
?>