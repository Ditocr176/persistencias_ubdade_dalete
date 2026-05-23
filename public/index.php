<?php
// 1. Configuración de las credenciales (Modifica estos datos)
$host     = 'localhost';
$db       = 'proyecto';
$user     = 'root';
$password = '';
$charset  = 'utf8mb4';

// 2. Construcción del DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// 3. Opciones de configuración de PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Activa el manejo de errores con excepciones
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve los datos como array asociativo
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva la emulación de consultas preparadas
];

// 4. Intento de conexión
try {
    $pdo = new PDO($dsn, $user, $password, $options);
    
    echo "¡Conexión exitosa a la base de datos! 🚀";

    // --- PRUEBA OPCIONAL: Descomenta las siguientes líneas si quieres probar una consulta ---
    /*
    $stmt = $pdo->query('SELECT VERSION() as version');
    $row = $stmt->fetch();
    echo "<br>Versión del servidor MySQL: " . $row['version'];
    */

} catch (\PDOException $e) {
    // Si algo sale mal, atrapa el error y lo muestra
    echo "Error de conexión: " . $e->getMessage() . " (Código de error: " . (int)$e->getCode() . ")";
}