<?php declare(strict_types=1);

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

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    // =========================================================================
    // EJEMPLO 1: SELECT con parámetros (Buscar usuarios activos de un país)
    // =========================================================================
    

    // La consulta lleva marcadores de posición (:status y :pais) en lugar de las variables directas
    $sql = 'SELECT ID, PRIMER_NOMBRE, PRIMER_APELLIDO, ALIAS 
            FROM usuario';

    // Preparamos la consulta
    $stmt = $pdo->prepare($sql);

    // Ejecutamos pasando los valores reales en un array asociativo
    $stmt->execute();

    // Recuperamos todos los registros que coincidieron
    $usuarios = $stmt->fetchAll();

    // Verificamos si trajo resultados y los mostramos
    if ($usuarios) {
        echo "<h2>Usuarios encontrados:</h2>";
        echo "<ul>";
        foreach ($usuarios as $usuario) {
            echo "<li>" . htmlspecialchars($usuario['PRIMER_NOMBRE']) . " (" . htmlspecialchars($usuario['ALIAS']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "No se encontraron usuarios que coincidan con la búsqueda.<br>";
    }
} catch (\PDOException $e) {
    echo "Error en la consulta: " . $e->getMessage();
}

