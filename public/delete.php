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
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    // Definir el ID del registro que vamos a eliminar
    $id = 2;

    // Preparar la consulta SQL con marcador de posición
    $sql = 'DELETE FROM USUARIO WHERE ID = :ID';
    $stmt = $pdo->prepare($sql);

    // Ejecutar la consulta pasando el parámetro
    $resultado = $stmt->execute([
        'ID' => $id,
    ]);

    if ($resultado) {
        $filasAfectadas = $stmt->rowCount();
        if ($filasAfectadas > 0) {
            echo "¡Registro eliminado con éxito! Filas afectadas: $filasAfectadas.";
        } else {
            echo "No se encontró ningún registro con ID = $id.";
        }
    }

} catch (PDOException $e) {
    echo "Error al eliminar el registro: " . $e->getMessage();
}
