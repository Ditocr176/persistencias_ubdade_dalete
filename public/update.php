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

    // Definir los datos que vamos a actualizar
    $id            = 2;
    $nuevoAlias    = 'DitoActualizado';
    $nuevoApellido = 'RobledoActualizado';

    // Preparar la consulta SQL con marcadores de posición
    $sql = 'UPDATE USUARIO
            SET PRIMER_APELLIDO = :PRIMER_APELLIDO,
                ALIAS = :ALIAS
            WHERE ID = :ID';

    $stmt = $pdo->prepare($sql);

    // Ejecutar la consulta pasando los parámetros
    $resultado = $stmt->execute([
        'PRIMER_APELLIDO' => $nuevoApellido,
        'ALIAS'           => $nuevoAlias,
        'ID'              => $id,
    ]);

    if ($resultado) {
        $filasAfectadas = $stmt->rowCount();
        if ($filasAfectadas > 0) {
            echo "¡Registro actualizado con éxito! Filas afectadas: $filasAfectadas.";
        } else {
            echo "No se encontró ningún registro con ID = $id o no hubo cambios en los datos.";
        }
    }

} catch (PDOException $e) {
    echo "Error al actualizar el registro: " . $e->getMessage();
}
