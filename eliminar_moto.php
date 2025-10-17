<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_moto'])) {
    $id_moto = $_POST['id_moto'];
    
    try {
        // Eliminar la moto de la base de datos
        $stmt = $pdo->prepare("DELETE FROM motos WHERE id_moto = :id_moto");
        $stmt->execute([':id_moto' => $id_moto]);
        
        echo "Moto eliminada correctamente.";
    } catch (PDOException $e) {
        echo "Error al eliminar la moto: " . $e->getMessage();
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Moto</title>
</head>
<body>
    <h1>Eliminar Moto</h1>
    <form method="POST">
        <label>ID de la moto a eliminar:</label>
        <input type="number" name="id_moto" required><br>
        <button type="submit" name="eliminar">Eliminar Moto</button>
    </form>
</body>
</html>
