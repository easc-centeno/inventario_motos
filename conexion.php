<?php
// conexion.php
$host = 'localhost';
$dbname = 'megapartesEdy'; // Nombre actualizado de la base de datos
$user = 'root'; // Cambiar si tienes un usuario diferente
$password = 'kali'; // Agregar la contraseña si aplica

try {
    // Establecer la conexión utilizando PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);

    // Configurar el modo de error para lanzar excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Bienvenidos ";
} catch (PDOException $e) {
    // Manejo de errores en la conexión
    die("Error en la conexión: " . $e->getMessage());
}
?>
