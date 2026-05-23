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

    // 2. Definir los datos que vamos a insertar
    $primerNombre = 'Milton';
    $primerApellido  = 'Robledo';
    $alias   = 'Dito';
    $id = 2;

    // 3. Preparar la consulta SQL con marcadores de posición (:nombre, :email, etc.)
    $sql = 'INSERT INTO USUARIO (ID, PRIMER_NOMBRE, PRIMER_APELLIDO, ALIAS) 
            VALUES (:ID, :PRIMER_NOMBRE, :PRIMER_APELLIDO, :ALIAS)';
    
    $stmt = $pdo->prepare($sql);

    // 4. Ejecutar la consulta pasando el array de datos
    $resultado = $stmt->execute([
        'ID' => $id,
        'PRIMER_NOMBRE'  => $primerNombre,
        'PRIMER_APELLIDO'   => $primerApellido,
        'ALIAS' => $alias
    ]);

    // 5. Verificar si la inserción fue exitosa
    if ($resultado) {
        echo "¡Registro insertado con éxito! 🎉<br>";
        
        // Obtener el ID del registro que se acaba de crear
        $nuevo_id = $pdo->lastInsertId();
        echo "El ID asignado al nuevo usuario es: " . $nuevo_id;
    }

} catch (\PDOException $e) {
    // Manejo de errores específicos (por ejemplo, si el email ya existe y es un campo UNIQUE)
    if ($e->getCode() == 23000) {
        echo "Error: El correo electrónico ya se encuentra registrado.";
    } else {
        echo "Error al insertar el registro: " . $e->getMessage();
    }
}